<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Models\AsicQuestion;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use Exception;

class AsicQuestionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $asicQuestions = AsicQuestion::query();

        $types = AsicQuestion::$questionTypes;

        if ($request->has('question')) {
            $asicQuestions->where('question', 'like', '%'.$request->get('question').'%');
        }

        if ($request->has('type')) {
            $asicQuestions->where('type', $request->get('type'));
        }

        if ($export) {
            return $asicQuestions;
        }

        $asicQuestions = $asicQuestions
            ->when($request->has('type'), function ($query) use ($request) {
                $query->orderBy('sort_order');
            }, function ($query) {
                $query->latest('id');
            })
        ->paginate();

        return view('templates.crm.admin.asic_question.index', compact('asicQuestions', 'request', 'types'));
    }

    public function updateSortOrder(Request $request)
    {
        $i = 1;
        foreach ($request->order as $o) {
            AsicQuestion::query()->where('id', $o)->update([
                'sort_order' => $i++,
            ]);
        }

        return redirect()->back();
    }

    public function create()
    {
        $types = AsicQuestion::$questionTypes;

        return view('templates.crm.admin.asic_question.create', compact('types'));
    }

    public function store(Request $request)
    {
        $asicQuestions = $this->validate(request(), [
            'question' => 'required|string',
            'type' => 'required|integer|in:'.implode(',', array_keys(AsicQuestion::$questionTypes)),
            'is_numeric' => 'nullable',
            'note' => 'nullable|string',
        ]);

        $asicQuestions['is_numeric'] = $request->is_numeric ?? '0';

        AsicQuestion::query()->create($asicQuestions);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('asic-questions.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-asic_question')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $asicQuestions = AsicQuestion::findOrFail($id);
        $types = AsicQuestion::$questionTypes;

        $asicQuestions->translationObject($locale);
        $obj = new AsicQuestion();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.asic_question.edit', compact('asicQuestions', 'translatable_fields', 'readonly', 'types'));
    }

    public function update(Request $request, $id)
    {
        $asicQuestions = AsicQuestion::findOrFail($id);

        $rules = [
            'question' => 'required|string',
            'type' => 'required|integer|in:'.implode(',', array_keys(AsicQuestion::$questionTypes)),
            'is_numeric' => 'nullable',
            'note' => 'nullable|string',
        ];

        $this->validate(request(), $rules);

        $asicQuestions->question = $request->get('question');
        $asicQuestions->locale = $request->get('locale');
        $asicQuestions->type = $request->get('type');
        $asicQuestions->is_numeric = $request->get('is_numeric') ?? '0';
        $asicQuestions->note = $request->get('note');
        $asicQuestions->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $asicQuestions = AsicQuestion::findOrFail($id);
        $asicQuestions->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'asic_questions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Asic Questions',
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
