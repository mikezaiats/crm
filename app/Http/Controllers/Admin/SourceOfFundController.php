<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use Illuminate\Support\Str;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\AffiliateWebsite;
use App\Models\SourceOfFundAnswer;
use App\Http\Controllers\Controller;
use App\Models\SourceOfFundQuestion;
use Exception;

class SourceOfFundController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $questions = SourceOfFundQuestion::query();

        if ($request->has('name')) {
            $questions->name($request->get('name'));
        }

        if ($request->has('affiliate_website')) {
            $questions->affiliateWebsite($request->get('affiliate_website'));
        }

        $questions->with(['affiliateWebsite'])->latest('id');

        if ($export) {
            $questions->with(['answers']);

            return $questions;
        }

        $questions = $questions->paginate();

        $affiliate_websites = AffiliateWebsite::pluck('name', 'id')->toArray();

        return view('templates.crm.admin.source_of_fund.index', compact('questions', 'request', 'affiliate_websites'));
    }

    public function create()
    {
        $affiliate_websites = AffiliateWebsite::all();
        $types = SourceOfFundQuestion::$types;

        return view('templates.crm.admin.source_of_fund.create', compact('types', 'affiliate_websites'));
    }

    public function store(Request $request)
    {
        $answers = [];

        $this->validate($request, [
            'name' => 'required|string|max:191',
            'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'type' => 'required|string|in:'.implode(',', SourceOfFundQuestion::$types),
            'answers.*' => 'required_unless:type,text,file,number|nullable|string|max:191',
            'placeholders.*' => 'required_unless:type,text,file,number|nullable|string|max:191',
            'is_text.*' => 'nullable|boolean',
            'scores.*' => 'required_unless:type,text,file,number|nullable|numeric|min:0',
        ]);

        ///  restructure answers to insert into db
        if (!in_array($request->type, ['text', 'file', 'number'])) {
            foreach ($request->get('answers', []) as $index => $answer) {
                if ($answer !== null && $answer !== '') {
                    $answers[] = [
                        'name' => $answer,
                        'is_text' => $request->input("is_text.$index", 0), // default 0 if not checked
                        'placeholder' => $request->input("placeholders.$index") ?: 'Please specify',
                        'score' => $request->input("scores.$index", 0), // default 0 if not provided
                    ];
                }
            }
        }

        foreach ($request->affiliate_website_id as $affiliate) {
            $question = SourceOfFundQuestion::query()->create(
                [
                    'name' => $request->name,
                    'key' => Str::slug($request->name, '_'),
                    'affiliate_website_id' => $affiliate,
                    'type' => $request->type,
                    'is_required' => $request->is_required ? '1' : '0',
                    'has_answer' => in_array($request->type, ['text', 'file', 'number']) ? '0' : '1',
                ]
            );

            // insert all answers to database
            $question->answers()->createMany($answers);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect(route('source-of-funds.index'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-source_of_fund')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly, $locale);
    }

    public function edit($id, $readonly = null, $locale = 'en')
    {
        $question = SourceOfFundQuestion::with('affiliateWebsite')->findOrFail($id);
        $question->translationObject($locale);
        $types = SourceOfFundQuestion::$types;

        $answers = $question->getTranslatedAnswers($locale);

        return view('templates.crm.admin.source_of_fund.edit', compact('question', 'readonly', 'answers', 'types'));
    }

    public function update(Request $request, $id)
    {
        $locale = $request->get('locale');
        $question = SourceOfFundQuestion::findOrFail($id);
        $is_edited = false;

        $this->validate($request, [
            'name' => 'required|string|max:191',
            'type' => 'required|string|in:' . implode(',', SourceOfFundQuestion::$types),
            'answers.*' => 'required_unless:type,text,file,number|nullable|string|max:191',
            'placeholders.*' => 'required_unless:type,text,file,number|nullable|string|max:191',
            'is_text.*' => 'required_unless:type,text,file,number|nullable|boolean',
            'scores.*' => 'required_unless:type,text,file,number|nullable|numeric|min:0',
        ]);

        $previous_name = $question->translationObject($locale)->name;
        $question->name = $request->get('name');
        $question->type = $request->get('type');
        $question->is_required = $request->get('is_required') ? '1' : '0';
        $question->has_answer = in_array($request->get('type'), ['text', 'file', 'number']) ? '0' : '1';
        $question->locale = $locale;
        $question->save();

        if ($question->wasChanged() || ($previous_name != $request->get('name'))) {
            $is_edited = true;
        }

        if (in_array($question->type, ['text', 'number', 'file'])) {
            $question->answers()->delete();
        } else {
            $answers = $request->input('answers', []);
            $is_texts = $request->input('is_text', []);
            $placeholders = $request->input('placeholders', []);
            $scores = $request->input('scores', []);

            foreach ($answers as $key => $answerName) {
                $isText = $is_texts[$key] ?? 0;
                $placeholder = $placeholders[$key] ?? 'Please specify';
                $score = $scores[$key] ?? 0;
                $answer = is_numeric($key) ? SourceOfFundAnswer::find($key) : null;

                if ($answer) {
                    if ($answer->name != $answerName || $answer->is_text != $isText || $answer->placeholder != $placeholder || $answer->score != $score) {
                        $answer->name = $answerName;
                        $answer->is_text = $isText;
                        $answer->placeholder = $placeholder;
                        $answer->score = $score;
                        $answer->save();
                        $is_edited = true;
                    }
                } else {
                    $question->answers()->create([
                        'name' => $answerName,
                        'is_text' => $isText,
                        'placeholder' => $placeholder,
                        'score' => $score,
                    ]);
                    $is_edited = true;
                }
            }

            if (!$is_edited) {
                $request->session()->flash('info', trans('content.no_changes'));
            } else {
                $request->session()->flash('success', trans('content.updated_successfully'));
            }
        }

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $question = SourceOfFundQuestion::findOrFail($id);
        $question->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'source_of_fund_questions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Source Of Fund Questions',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
