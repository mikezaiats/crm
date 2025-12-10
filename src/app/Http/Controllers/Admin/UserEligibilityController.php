<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use App\Models\User;
use App\Models\ErrorLog;
use App\Models\Application;
use App\Jobs\ProcessDataExportJob;
use App\Models\AsicQuestion;
use Illuminate\Http\Request;
use App\Models\UserEligibility;
use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;
use Exception;

class UserEligibilityController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user_eligibilities = UserEligibility::query();

        if ($request->has('name')) {
            $name = $request->get('name');
            $user_eligibilities->whereHas('application', function ($p) use ($name) {
                $p->whereHas('user', function ($u) use ($name) {
                    $u->name($name);
                })->orWhereHas('company', function ($c) use ($name) {
                    $c->name($name);
                });
            });
        }

        if ($request->has('question')) {
            $question = $request->get('question');
            $user_eligibilities->whereHas('asicQuestion', function ($q) use ($question) {
                $q->question($question);
            })->orWhereHas('asicAnswer', function ($a) use ($question) {
                $a->answer($question);
            });
        }

        $user_eligibilities->latest('id')->with(['application.user', 'asicQuestion', 'asicAnswer', 'application.mainUser']);

        if ($export) {
            return $user_eligibilities->get()->groupBy('application.mainUser.full_name', 'application.id');
        }

        $user_eligibilities = $user_eligibilities->paginate();

        return view('templates.crm.admin.user_eligibility.index', compact('user_eligibilities', 'request'));
    }

    public function create(Request $request)
    {
        $questions = AsicQuestion::all();
        $users = User::userRoleSettings()->whereHas('role', function ($r) {
            $r->whereIn('name', Role::$client_roles);
        })->get();

        $eleigibility_ques_count = UserEligibility::ELEIGIBILITY_QUES_COUNT;
        $app_id = $request->get('app_id');

        return view('templates.crm.admin.user_eligibility.create', compact('questions', 'users', 'eleigibility_ques_count', 'app_id'));
    }

    public function store(Request $request)
    {
        $user_ids = User::userRoleSettings()->whereHas('role', function ($r) {
            $r->whereIn('name', Role::$client_roles);
        })->pluck('id')->toArray();

        $rules = [
            'user_id' => 'required|in:'.implode(',', (array) $user_ids),
        ];

        for ($num = 1; $num <= UserEligibility::ELEIGIBILITY_QUES_COUNT; $num++) {
            $rules['question_'.$num] = 'required|exists:asic_questions,id,deleted_at,NULL';
            $rules['ans_'.$num] = 'required|exists:asic_answers,id,deleted_at,NULL';
        }
        $this->validate(request(), $rules);

        $application_id = User::query()->where('id', $request->get('user_id'))->pluck('application_id')->first();

        foreach (range(1, UserEligibility::ELEIGIBILITY_QUES_COUNT) as $num) {
            $row = [
                'application_id' => $application_id,
                'asic_question_id' => $request->get('question_'.$num),
                'asic_answer_id' => $request->get('ans_'.$num),
            ];
            UserEligibility::query()->create($row);
        }

        // update the profile strength
        $user = User::query()->where('application_id', $application_id)->first();
        Application::updateApplicationStrength('client_eligibility', $user);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('user-eligibilities.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-user_eligibility')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        abort_if(!Application::isMyApplication($id), 403);

        $user_eligibility = UserEligibility::with(['asicQuestion', 'asicAnswer'])->where('application_id', $id)->get();

        $questions = AsicQuestion::all();
        $applications = Application::all();
        $eleigibility_ques_count = UserEligibility::ELEIGIBILITY_QUES_COUNT;

        return view('templates.crm.admin.user_eligibility.edit', compact('user_eligibility', 'questions', 'applications', 'eleigibility_ques_count', 'id', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $referrer = AppServiceProvider::getRefererUrl($request);

        abort_if(!Application::isMyApplication($id), 403);

        $user = User::query()->where('application_id', $id)->first();
        $user_questions = $user->application->userEligibility()->get();
        foreach ($user_questions as $question) {
            $rules['question.'.$question->asic_question_id] = 'required|numeric';
        }

        $client_eligibility = $this->validate(request(), $rules);

        foreach ($user_questions as &$question) {
            $question->asic_answer_id = $client_eligibility['question'][$question->asic_question_id];
            $question->save();
        }

        // update the profile strength
        Application::updateApplicationStrength('client_eligibility', $user);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return $referrer ? redirect()->to($referrer) : redirect()->route('user-eligibilities.index');
    }

    public function destroy(Request $request, $id)
    {
        abort_if(!Application::isMyApplication($id), 403);

        $user_eligibilities = UserEligibility::query()->where('application_id', $id)->get();
        foreach ($user_eligibilities as $user_eligibility) {
            $user_eligibility->delete();
        }

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $collection = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'user_eligibilities',
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'User Eligibility',
                collectionData: $collection,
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
