<?php

namespace App\Http\Controllers\Admin;

use App\Models\AsicAnswer;
use App\Models\AsicQuestion;
use Illuminate\Http\Request;
use App\Models\QuestionDependency;
use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;

class QuestionDependencyController extends Controller
{
    public function index(Request $request)
    {
        $questions = QuestionDependency::query();

        if ($request->has('q')) {
            $question = $request->get('q');
            $questions->whereHas('question', function ($q) use ($question) {
                $q->question($question);
            });
        }

        if ($request->has('question_id')) {
            $questions->where('question_id', $request->get('question_id'));
        }

        $questions = $questions->with([
            'question',
            'answer',
            'dependentQuestion',
            'dependentAnswer',
            'dependentQuestionSecond',
            'dependentAnswerSecond'
        ]);

        $questions = $questions->latest('id')->paginate();

        return view('templates.crm.admin.dependency_question.index', compact('questions', 'request'));
    }

    public function create(Request $request)
    {
        $asic_questions = AsicQuestion::query()->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION)->get();

        $asic_answers = AsicAnswer::query()->get();

        $referrer = AppServiceProvider::getRefererUrl($request);

        return view('templates.crm.admin.dependency_question.create', compact('asic_questions', 'asic_answers', 'referrer'));
    }

    public function store(Request $request)
    {
        $question = $request->validate([
            'question_id' => 'required|integer|exists:asic_questions,id',
            'answer_id' => 'required|integer|exists:asic_answers,id',
            'dependent_question_id' => 'required|integer|exists:asic_questions,id',
            'dependent_answer_id' => 'required|integer|exists:asic_answers,id',
            'dependent_question_id_second' => 'nullable|integer|exists:asic_questions,id',
            'dependent_answer_id_second' => 'nullable|integer|exists:asic_answers,id',
        ]);

        QuestionDependency::query()->create($question);

        $request->session()->flash('success', trans('content.created_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('question-dependencies.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $question_dependency = QuestionDependency::findOrFail($id);

        $readonly = null;
        if (!auth()->user()?->can('edit-question_dependencies')) {
            $readonly = 'disabled';
        }

        return $this->edit($question_dependency, $readonly, $locale);
    }

    public function edit($question_dependency, $readonly, $locale = 'en')
    {
        $asic_questions = AsicQuestion::query()->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION)->get();

        $asic_answers = AsicAnswer::query()->get();

        return view('templates.crm.admin.dependency_question.edit', compact('readonly', 'question_dependency', 'asic_questions', 'asic_answers'));
    }

    public function update(Request $request, $id)
    {
        $question_dependency = QuestionDependency::findOrFail($id);

        $rules = [
            'question_id' => 'required|integer|exists:asic_questions,id',
            'answer_id' => 'required|integer|exists:asic_answers,id',
            'dependent_question_id' => 'required|integer|exists:asic_questions,id',
            'dependent_answer_id' => 'required|integer|exists:asic_answers,id',
            'dependent_question_id_second' => 'nullable|integer|exists:asic_questions,id',
            'dependent_answer_id_second' => 'nullable|integer|exists:asic_answers,id',
        ];

        $this->validate($request, $rules);

        $question_dependency->question_id = $request->question_id;
        $question_dependency->answer_id = $request->answer_id;
        $question_dependency->dependent_question_id = $request->dependent_question_id;
        $question_dependency->dependent_answer_id = $request->dependent_answer_id;
        $question_dependency->dependent_question_id_second = $request->dependent_question_id_second;
        $question_dependency->dependent_answer_id_second = $request->dependent_answer_id_second;
        $question_dependency->save();

        return back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $question_dependency = QuestionDependency::findOrFail($id);
        $question_dependency->delete();

        return session()->flash('success', trans('content.deleted_successfully'));
    }
}
