<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Models\AsicAnswer;
use App\Models\AsicQuestion;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use Exception;
use Illuminate\Validation\Rule;

class AsicAnswerController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $asicAnswers = AsicAnswer::query();

        if ($request->has('q')) {
            $question = $request->get('q');
            $asicAnswers->answer($question)
                ->orWhereHas('asicQuestion', function ($q) use ($question) {
                    $q->question($question);
                });
        }

        if ($request->has('question_id')) {
            $asicAnswers->where('asic_question_id', $request->get('question_id'));
        }

        if ($export) {
            return $asicAnswers;
        }

        $asicAnswers = $asicAnswers->with(['asicQuestion'])
                ->orderBy('sort_order')
                ->latest('id')
                ->paginate();

        $types = AsicQuestion::$questionTypes;

        return view('templates.crm.admin.asic_answer.index', compact('asicAnswers', 'request', 'types'));
    }

    public function updateSortOrder(Request $request)
    {
        $i = 1;
        foreach ($request->order as $o) {
            AsicAnswer::query()->where('id', $o)->update([
                'sort_order' => $i++,
            ]);
        }

        return redirect()->back();
    }

    public function create()
    {
        $asic_questions = AsicQuestion::all();

        return view('templates.crm.admin.asic_answer.create', compact('asic_questions'));
    }

    public function store(Request $request)
    {
        $rules = [
            'asic_question_id' => 'required|numeric|exists:asic_questions,id,deleted_at,NULL',
            'question_answer' => 'required|string',
            'correct' => 'required',
            'is_text' => 'nullable',
            'is_selected' => 'nullable',
            'score' => 'nullable|numeric|min:0',
            'select_question_id' => 'nullable|numeric|exists:asic_questions,id,deleted_at,NULL'. Rule::requiredIf($request->is_selected == 1),
            'asic_answer' => 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL'. Rule::requiredIf($request->is_selected == 1),
        ];

        $asicAnswers = $this->validate(request(), $rules);

        $asicAnswers['is_text'] = $request->is_text ?? '0';

        $asicAnswers['is_selected'] = $request->is_selected ?? '0';

        AsicAnswer::query()->create($asicAnswers);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('asic-answers.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-asic_answer')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $asicAnswers = AsicAnswer::findOrFail($id);

        $asicAnswers->translationObject($locale);
        $asic_questions = AsicQuestion::all();

        $obj = new AsicAnswer();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.asic_answer.edit', compact('asicAnswers', 'asic_questions', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $asicAnswers = AsicAnswer::findOrFail($id);

        $rules = [
            'question_answer' => 'required|string',
            'is_text' => 'nullable',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['asic_question_id'] = 'required|numeric|exists:asic_questions,id,deleted_at,NULL';
            $rules['correct'] = 'required';
            $rules['is_selected'] = 'nullable';
            $rules['select_question_id'] = [
                'nullable',
                'numeric',
                Rule::exists('asic_questions', 'id')->whereNull('deleted_at'),
                Rule::requiredIf($request->is_selected == 1),
            ];
            $rules['asic_answer'] = [
                'nullable',
                'numeric',
                Rule::exists('asic_answers', 'id')->whereNull('deleted_at'),
                Rule::requiredIf($request->is_selected == 1),
            ];
            $rules['score'] = 'nullable|numeric|min:0';
        }

        $this->validate(request(), $rules);

        if ($request->get('is_selected') != '1') {
            $request->merge([
                'select_question_id' => null,
                'asic_answer' => null,
            ]);
        }

        $asicAnswers->asic_question_id = $request->get('asic_question_id');
        $asicAnswers->question_answer = $request->get('question_answer');
        $asicAnswers->correct = $request->get('correct');
        $asicAnswers->is_text = $request->get('is_text') ?? '0';
        $asicAnswers->is_selected = $request->get('is_selected') ?? '0';
        $asicAnswers->select_question_id = $request->get('select_question_id');
        $asicAnswers->asic_answer = $request->get('asic_answer');
        $asicAnswers->locale = $request->get('locale');
        $asicAnswers->score = $request->get('score');
        $asicAnswers->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $asicAnswers = AsicAnswer::findOrFail($id);
        $asicAnswers->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function getQuestionAnswers(Request $request)
    {
        $question_id = $request->input('questionId');
        $answers = [];
        if (!empty($question_id)) {
            $answers = AsicAnswer::query()->where('asic_question_id', $question_id)->get()->toArray();
        }

        return response()->json([
            'data' => json_encode($answers),
            'status' => !empty($answers),
        ]);
    }

    public function getAnswers(Request $request)
    {
        $question_id = $request->input('asic_question_id');
        $answers = [];
        if (!empty($question_id)) {
            $answers = AsicAnswer::query()->where('asic_question_id', $question_id)->get()->toArray();
        }

        return response()->json([
            'data' => $answers,
            'status' => !empty($answers),
        ]);
    }

    public function getQuestions()
    {
        $asic_questions = AsicQuestion::all();

        return response()->json([
            'data' => $asic_questions,
            'status' => !empty($asic_questions),
        ]);
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'asic_answers',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Asic Answers',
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
