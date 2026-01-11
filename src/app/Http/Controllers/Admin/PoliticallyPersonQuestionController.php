<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\AffiliateWebsite;
use App\Models\ErrorLog;
use App\Models\PoliticallyPersonAnswer;
use App\Models\PoliticallyPersonQuestion;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PoliticallyPersonQuestionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $questions = PoliticallyPersonQuestion::query();

        if ($request->has('name')) {
            $questions->name($request->get('name'));
        }
        $questions = $questions->withAggregate('affiliateWebsite', 'name')->with('answers');

        if ($export) {
            return $questions;
        }

        $questions = $questions->latest('id')->paginate();

        return view('templates.crm.admin.political_question.index', compact('questions', 'request'));
    }

    public function create()
    {
        $types = PoliticallyPersonQuestion::$types;

        $affiliate_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.political_question.create', compact('types', 'affiliate_websites'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'name' => 'required|unique:kyc_questionnaire,name,NULL,id,deleted_at,NULL',
            'type' => 'required',
            'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'is_required' => 'required',
            'answers.*' => 'required_unless:type,text,file,number|nullable|string|max:191',
        ]);

        if (!in_array($request->type, ['text'])) {
            foreach ($request->get('answers') as $answer) {
                $answers[] = ['name' => $answer];
            }
        }

        foreach ($request->affiliate_website_id as $affiliate) {
            $question = PoliticallyPersonQuestion::query()->create([
                'name' => $request->name,
                'key' => Str::slug($request->name, '_'),
                'affiliate_website_id' => $affiliate,
                'type' => $request->type,
                'is_required' => $request->is_required ? '1' : '0',
                'has_answer' => $request->answers ? '1' : '0',
            ]);

            $question->answers()->createMany($answers);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('political-questions.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-political_questions')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $question = PoliticallyPersonQuestion::with('affiliateWebsite')->findOrFail($id);

        $question->translationObject($locale);
        $obj = new PoliticallyPersonQuestion();
        $translatable_fields = $obj->getTranslatable();
        $types = PoliticallyPersonQuestion::$types;
        $answers = $question->getTranslatedAnswers($locale);

        return view('templates.crm.admin.political_question.edit', compact('question', 'translatable_fields', 'readonly', 'answers', 'types'));
    }

    public function update(Request $request, $id)
    {
        $locale = $request->get('locale');
        $question = PoliticallyPersonQuestion::findOrFail($id);
        $old_answers = $question->getTranslatedAnswers($locale)->pluck('name', 'id')->toArray();

        $this->validate($request, [
            'name' => 'required|string|max:191',
            'answers.*' => 'required|string|max:191',
        ]);

        $old_name = $question->translationObject($locale)->name;
        $question->name = $request->get('name');
        $question->type = $request->get('type');
        $question->is_required = $request->get('is_required') ? '1' : '0';
        $question->locale = $locale;
        $question->save();

        $added_answers = array_diff($request->answers, $old_answers);
        foreach ($added_answers as $id => $answer) {
            $result = PoliticallyPersonAnswer::query()->where('id', $id)->where('kyc_questionnaire_id', $question->id)->first();
            if ($result) {
                $result->name = $answer;
            } else {
                $result = $question->answers()->create(['name' => $answer]);
            }
            $result->locale = $locale;
            $result->save();
        }

        $updated_answers = array_diff($old_answers, $request->answers);
        $deleted_answers = array_diff_key($updated_answers, $added_answers);
        PoliticallyPersonAnswer::whereIn('id', array_keys($deleted_answers))->delete();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $question = PoliticallyPersonQuestion::findOrFail($id);
        $question->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'politically_person_questions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Politically Person Question',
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
