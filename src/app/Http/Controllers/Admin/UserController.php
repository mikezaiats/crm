<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use App\Models\User;
use App\Models\Gender;
use App\Models\AppType;
use App\Models\Country;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Rules\ValidBirthdate;
use App\Enums\ApplicationEnum;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Enums\AccountFormVersionStatus;

class UserController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $users = User::query()->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('email')) {
            $users->email($request->get('email'));
        }

        if ($request->has('name')) {
            $users->name($request->get('name'));
        }

        if ($request->has('phone')) {
            $users->phone($request->get('phone'));
        }

        if ($request->has('country')) {
            $country = $request->get('country');
            $users->whereHas('country', function ($q) use ($country) {
                $q->name($country);
            });
        }

        if ($request->has('role')) {
            $role = $request->get('role');
            $users->whereHas('role', function ($q) use ($role) {
                $q->displayName($role);
            });
        }

        $users = $users->latest('id')->with([
            'application.user',
            'country',
            'role',
        ])->paginate();

        return view('templates.crm.admin.user.index', compact('users', 'request'));
    }

    public function create()
    {
        $users = User::userRoleSettings()->get();

        $countries = Country::getCountries();

        $roles = Role::orderBy('display_name')->pluck('display_name', 'id');

        $genders = Gender::getGenders();

        return view('templates.crm.admin.user.create', compact('users', 'countries', 'roles', 'genders'));
    }

    public function store(Request $request)
    {
        $user_ids = User::userRoleSettings()->whereHas('role', function ($r) {
            $r->whereIn('name', Role::$client_roles);
        })->pluck('id')->toArray();

        $user = $this->validate(request(), [
            'user_id' => 'required|in:'.implode(',', (array) $user_ids),
            'first_name' => 'required|string|alpha_spaces|max:50',
            'last_name' => 'required|string|alpha_spaces|max:50',
            'email' => 'required|email|unique:users,email,NULL,id,deleted_at,NULL',
            'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL',
            'birthdate' => ['nullable', 'date', 'date_format:Y-m-d', new ValidBirthdate()],
            'post_code' => 'nullable|numeric',
            'phone_number' => 'nullable|numeric|min:12',
            'city' => 'nullable|string|max:191',
            'address' => 'nullable|string|max:191',
            'password' => 'required|string',
            'country_id' => 'nullable|exists:countries,id,deleted_at,NULL',
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'profile_pic' => 'nullable|file|image|max:5000',
        ]);

        $applicationId = User::find($user['user_id'])->application_id;

        $user['password'] = Hash::make($user['password']);
        $user['application_id'] = $applicationId;
        $user['phone'] = $user['post_code'].'-'.$user['phone_number'];

        unset($user['post_code'], $user['phone_number']);

        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');

            $file_name = file_upload('/storage/users/', $file);

            $user['profile_pic'] = $file_name;
        }

        $newUser = User::query()->create($user);

        // convert application to joint
        $userApp = Application::find($applicationId);

        $appStrength = Application::getAppProfileStrength($userApp);
        if ($newUser && array_key_exists('strength_data', $appStrength)) {
            $appStrength = $appStrength['strength_data'];

            $affiliateWebsite = $userApp?->affiliateWebsite;
            $accType = $userApp?->appType;

            $profileStrengthAttributes = ApplicationEnum::getProfileStrengthAttributes();

            foreach ($profileStrengthAttributes[$affiliateWebsite->id][$accType->name] as $key => $value) {
                if (in_array($key, ['profile_information', 'documents'])) {
                    $user_form_data[$newUser->id] = $profileStrengthAttributes[$affiliateWebsite->id][$accType->name][$key];
                    $profile_strength[$key] = $user_form_data;
                } else {
                    $profile_strength[$key] = $value;
                }
            }

            $userApp->profile_strength = json_encode($profile_strength);
            $userApp->app_type_id = AppType::query()->where('name', 'joint')->value('id');
            $userApp->save();
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('users.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-user')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $user = User::findOrFail($id);

        abort_if(!Application::isMyApplication($user->application_id), 403);

        $countries = Country::getCountries();

        $roles = Role::orderBy('display_name')->pluck('display_name', 'id');

        $genders = Gender::getGenders();

        return view('templates.crm.admin.user.edit', compact('user', 'countries', 'roles', 'readonly', 'genders'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        abort_if(!Application::isMyApplication($user->application_id), 403);

        $rules = [
            'first_name' => 'required|string|alpha_spaces|max:50',
            'last_name' => 'required|string|alpha_spaces|max:50',
            'email' => 'required|email|unique:users,email,'.$id.',id,deleted_at,NULL',
            'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL',
            'birthdate' => ['nullable', 'date', 'date_format:Y-m-d', new ValidBirthdate()],
            'post_code' => 'required|numeric',
            'phone_number' => 'required|numeric|min:12',
            'city' => 'nullable|string|max:191',
            'address' => 'nullable|string|max:191',
            'password' => 'nullable|string',
            'country_id' => 'nullable|exists:countries,id,deleted_at,NULL',
            'profile_pic' => 'nullable|file|image|max:5000',
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
        ];

        $this->validate(request(), $rules);

        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');
            $file_name = file_upload('/storage/users/', $file);

            $user['profile_pic'] = $file_name;
        }

        $phone = $request->post_code.'-'.$request->phone_number;
        unset($request->post_code, $request->phone_number);

        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->gender_id = $request->gender_id;
        $user->birthdate = $request->birthdate;
        $user->phone = $phone;
        $user->city = $request->city;
        $user->address = $request->address;
        if (trim($request->get('password')) != '') {
            $user->password = Hash::make($request->password);
        }
        $user->country_id = $request->country_id;
        $user->role_id = $request->role_id;
        $user->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('users.index');
    }

    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);

        abort_if(!Application::isMyApplication($user->application_id), 403);

        $user->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function loginAs($id)
    {
        if (!$id) {
            return redirect()->back();
        }

        // Find the user or fail if the user does not exist.
        $userToLogin = User::query()->findOrFail($id);

        // Check if the current user has the necessary permissions to log in as this user.
        abort_if(
            auth()->user()->application_id == $userToLogin->application_id
            || !Application::isMyApplication($userToLogin->application_id),
            403,
            'Unauthorized action.'
        );

        $originalUser = auth()->user();

        // Store the original user's ID in the session for future reference.
        session()->put('original_user_id', $originalUser->id);

        // Perform the login as the target user.
        auth()->login($userToLogin);

        activity()
            ->causedBy($originalUser)
            ->performedOn($userToLogin)
            ->log('Impersonated');

        // Redirect to the dashboard after a successful impersonation.
        return redirect()->route('dashboard');
    }

    public function getUsers(Request $request)
    {
        $name = mysql_escape($request->name);

        return Application::query()
            ->userApplications()
            ->active()
            ->select([
                'users.application_id as application_id',
                'users.id as id',
                'users.email as email',
                DB::raw("IF(app_types.name = 'corporate', companies.company_name,  CONCAT(users.first_name, ' ', users.last_name)) as name"),
            ])
            ->join('app_types', 'applications.app_type_id', '=', 'app_types.id')
            ->join('users', 'users.application_id', '=', 'applications.id')
            ->leftJoin('companies', 'companies.application_id', '=', 'applications.id')
            ->where(function ($q) use ($name) {
                $q->whereRaw("companies.company_name like '%$name%'")
                    ->orWhere(function ($query) use ($name) {
                        $query->whereRaw("(CONCAT(users.first_name, ' ', users.last_name) like '%$name%'")->whereRaw('companies.company_name is null)');
                    })
                    ->orWhereRaw("email like '%$name%'");
            })
            ->limit(50)
            ->get();
    }

    public function getApplications(Request $request)
    {
        $name = $request->name;

        return Application::query()
            ->userApplications()
            ->select([
                'users.application_id as id',
                'users.email as email',
                DB::raw("IF(app_types.name = 'corporate', companies.company_name,  CONCAT(users.first_name, ' ', users.last_name)) as name"),
            ])
            ->join('app_types', 'applications.app_type_id', '=', 'app_types.id')
            ->join('users', 'users.application_id', '=', 'applications.id')
            ->leftJoin('companies', 'companies.application_id', '=', 'applications.id')
            ->whereIn('users.role_id', [11,30,20,153])
            ->where(function ($q) use ($name) {
                $q->whereRaw("companies.company_name like '%$name%'")
                    ->orWhere(function ($query) use ($name) {
                        $query->where(function ($q) use ($name) {
                            $q->where('users.first_name', 'like', "%$name%")
                                ->orWhere('users.last_name', 'like', "%$name%")
                                ->orWhereRaw("(CONCAT(users.first_name, ' ', users.last_name) like '%$name%')")
                                ->whereNull('companies.company_name');
                        });
                    })->orWhereRaw("email like '%$name%'");
            })
            ->limit(50)
            ->get();
    }

    public function exchangeCheckEmail()
    {
        $email = request()->get('email');

        $user = User::query()->where('email', $email)
            ->whereHas('application.mainAppWallet')
            ->first()?->getUserHolderName();

        return $user ?? false;
    }

    public function getAccountFormVersions(Request $request)
    {
        $userLanguage = ($request->language ?? $this->user?->language?->abbreviation) ?? 'en';

        $acceptedAccountVersions = $this->user->acceptedAccountFormVersions()
            ->with([
                'accountForm' => fn ($q) => $q->translated(),
            ])
            ->where('status', AccountFormVersionStatus::Released)
            ->wherePivotNull('accepted_at')
            ->where('language', $userLanguage)
            ->translated(locale: $userLanguage)
            ->get()
            ->map(fn ($version) => [
                'id' => $version->id,
                'name' => $version->accountForm?->name,
                'changes_description' => $version->changes_description,
                'new_file' => asset('/storage/account-forms/' . $version->new_file),
            ]);

        return response()->json([
            'success' => true,
            'forms' => $acceptedAccountVersions,
        ]);
    }
}
