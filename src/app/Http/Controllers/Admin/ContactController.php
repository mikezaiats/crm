<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Contact;
use App\Models\ContactReminder;
use App\Models\Country;
use App\Models\Gender;
use App\Models\Language;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public const CONTACT_CATEGORIES = ['individual', 'broker', 'ib'];

    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $contacts = Contact::query();

        if ($request->has('name')) {
            $contacts->name($request->get('name'));
        }

        if ($request->has('email')) {
            $contacts->email($request->get('email'));
        }

        if ($request->has('phone')) {
            $contacts->phone($request->get('phone'));
        }

        if ($request->has('country')) {
            $contacts->country($request->get('country'));
        }

        if ($request->has('status')) {
            $contacts->status($request->get('status'));
        }

        if (in_array(auth()->user()?->role?->name, Role::$account_manager_roles)) {
            $contacts->where('assigned_user_id', $this->user->id);
        } else {
            $contacts->where(function ($q) {
                $q->whereHas('owner', function ($u) {
                    $u->whereHas('application', function ($a) {
                        $a->userApplications();
                    });
                })->orWhereHas('inCharge', function ($u) {
                    $u->whereHas('application', function ($a) {
                        $a->userApplications();
                    });
                });
            });
        }

        $contacts = $contacts->with(['owner', 'inCharge'])->latest('id')->paginate();

        $contact_app_ids = [];

        if ($this->user->can('save-contact-reminder-manage_application')) {
            $logged_in_app_id = $this->user->application_id;
            $contact_app_ids = ContactReminder::query()->where([
                'model' => 'Contact',
            ])->where(function ($q) use ($logged_in_app_id) {
                $q->where([
                    'admin_application_id' => $logged_in_app_id,
                    'recipient_application_id' => null,
                ])->orWhere([
                    'recipient_application_id' => $logged_in_app_id,
                ]);
            })
                ->where('contact_time', '>=', date('Y-m-d H:i', strtotime('now')))
                ->pluck('model_id')->toArray();
        }

        return view('templates.crm.admin.contact.index', compact('contacts', 'request', 'contact_app_ids'));
    }

    public function create(Request $request)
    {
        $countries = Country::getCountries();

        $languages = Language::getTranslatedContent(Language::all(), session('locale'));

        $genders = Gender::GetGenders();

        $contact_categories = self::CONTACT_CATEGORIES;

        $active_pill = $request->old('contact_category');
        if (!$active_pill) {
            $active_pill = $contact_categories[0];
        }

        return view('templates.crm.admin.contact.create', compact('countries', 'languages', 'contact_categories', 'genders', 'active_pill'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'contact_category' => 'required',
            'file' => 'nullable|mimes:csv,txt|max:8192',
        ]);

        $ignored_count = 0;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $file_name = file_upload('/storage/contacts', $file);
            $file_n = asset('/storage/contacts/' . $file_name);
            $file = fopen($file_n, 'r');
            $genders = Gender::query()->pluck('id', 'name')->toArray();
            $contacts = [];

            switch ($request->get('contact_category')) {
                case 'individual':
                    $first_round = true;
                    while (($data = fgetcsv($file, 200, ',')) !== false) {
                        if ($first_round) {
                            $first_round = false;
                        } else {
                            if (count($data) != 13) {
                                $ignored_count++;

                                continue;
                            }

                            $gender = ucfirst(strtolower($data[11]));
                            $contact['first_name'] = !empty($data[0]) ? $data[0] : null;
                            $contact['last_name'] = !empty($data[1]) ? $data[1] : null;
                            $contact['channels'] = !empty($data[2]) ? $data[2] : null;
                            $contact['social_links'] = !empty($data[3]) ? $data[3] : null;
                            $contact['email'] = !empty($data[4]) ? $data[4] : null;
                            $contact['phone'] = !empty($data[5]) ? $data[5] : null;
                            $contact['country'] = !empty($data[6]) ? $data[6] : null;
                            $contact['city'] = !empty($data[7]) ? $data[7] : null;
                            $contact['company_name'] = !empty($data[8]) ? $data[8] : null;
                            $contact['equity'] = !empty($data[9]) ? $data[9] : null;
                            $contact['comment'] = !empty($data[10]) ? $data[10] : null;
                            $contact['gender_id'] = array_key_exists($gender, $genders) ? $genders[$gender] : null;
                            $contact['address'] = !empty($data[12]) ? $data[12] : null;
                            $contact['user_id'] = $this->user->id;
                            $contact['contact_category'] = $request->get('contact_category');
                            $contact['status'] = '0';
                            $contact['assigned_user_id'] = $this->user->id;

                            $contacts[] = $contact;
                        }
                    }
                    fclose($file);

                    $contacts = collect($contacts);
                    $chunks = $contacts->chunk(500);
                    foreach ($chunks as $chunk) {
                        Contact::insert($chunk->toArray());
                    }

                    break;
                case 'broker':
                    $first_round = true;
                    while (($data = fgetcsv($file, 200, ',')) !== false) {
                        if ($first_round) {
                            $first_round = false;
                        } else {
                            if (count($data) != 16) {
                                $ignored_count++;

                                continue;
                            }

                            $gender = ucfirst(strtolower($data[14]));
                            $contact['company_name'] = $data[0] ?? null;
                            $contact['website_url'] = $data[1] ?? null;
                            $contact['country'] = $data[2] ?? null;
                            $contact['city'] = $data[3] ?? null;
                            $contact['capital'] = $data[4] ?? null;
                            $contact['license_type_legal_status'] = $data[5] ?? null;
                            $contact['company_size'] = $data[6] ?? null;
                            $contact['gm_info'] = $data[7] ?? null;
                            $contact['ceo_info'] = $data[8] ?? null;
                            $contact['sales_manager_info'] = $data[9] ?? null;
                            $contact['sales_executive_info'] = $data[10] ?? null;
                            $contact['email'] = $data[11] ?? null;
                            $contact['phone'] = $data[12] ?? null;
                            $contact['comment'] = $data[13] ?? null;
                            $contact['gender_id'] = array_key_exists($gender, $genders) ? $genders[$gender] : null;
                            $contact['address'] = $data[15] ?? null;
                            $contact['user_id'] = $this->user->id;
                            $contact['contact_category'] = $request->get('contact_category');
                            $contact['status'] = '0';
                            $contact['assigned_user_id'] = $this->user->id;
                            $contacts[] = $contact;
                        }
                    }
                    fclose($file);

                    $contacts = collect($contacts);
                    $chunks = $contacts->chunk(500);
                    foreach ($chunks as $chunk) {
                        Contact::insert($chunk->toArray());
                    }

                    break;
                case 'ib':
                    $first_round = true;
                    while (($data = fgetcsv($file, 200, ',')) !== false) {
                        if ($first_round) {
                            $first_round = false;
                        } else {
                            if (count($data) != 16) {
                                $ignored_count++;

                                continue;
                            }

                            $gender = ucfirst(strtolower($data[14]));

                            $contact['first_name'] = $data[0] ?? null;
                            $contact['last_name'] = $data[1] ?? null;
                            $contact['main_specialty'] = $data[2] ?? null;
                            $contact['bio'] = $data[3] ?? null;
                            $contact['channels'] = $data[4] ?? null;
                            $contact['social_links'] = $data[5] ?? null;
                            $contact['followers_count'] = !empty($data[6]) ? $data[6] : null;
                            $contact['engagement'] = !empty($data[7]) ? $data[7] : null;
                            $contact['email'] = !empty($data[8]) ? $data[8] : null;
                            $contact['phone'] = !empty($data[9]) ? $data[9] : null;
                            $contact['country'] = $data[10] ?? null;
                            $contact['city'] = $data[11] ?? null;
                            $contact['company_name'] = $data[12] ?? null;
                            $contact['comment'] = $data[13] ?? null;
                            $contact['gender_id'] = array_key_exists($gender, $genders) ? $genders[$gender] : null;
                            $contact['address'] = $data[15] ?? null;
                            $contact['user_id'] = $this->user->id;
                            $contact['contact_category'] = $request->get('contact_category');
                            $contact['status'] = '0';
                            $contact['assigned_user_id'] = $this->user->id;
                            $contacts[] = $contact;
                        }
                    }
                    fclose($file);

                    $contacts = collect($contacts);
                    $chunks = $contacts->chunk(500);
                    foreach ($chunks as $chunk) {
                        Contact::insert($chunk->toArray());
                    }

                    break;
            }
        } else {
            $contact = $this->validate(request(), [
                'contact_category' => 'nullable|string|max:191',
                'first_name' => 'nullable|string|max:191|required_unless:contact_category,contact_category_broker',
                'last_name' => 'nullable|string|max:191|required_unless:contact_category,contact_category_broker',
                'email' => 'nullable|max:191|email|unique:contacts|required_unless:contact_category,contact_category_broker',
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL|required_unless:contact_category,contact_category_broker',
                'phone' => 'required|string|max:191',
                'city' => 'nullable|string|max:191',
                'address' => 'nullable|string|max:191',
                'country' => 'required|string',
                'comment' => 'nullable|string',
                'channels' => 'nullable|string',
                'social_links' => 'nullable|string',
                'company_name' => 'nullable|string',
                'company_size' => 'nullable|string',
                'equity' => 'nullable|string',
                'website_url' => 'nullable|string',
                'capital' => 'nullable|string',
                'license_type_legal_status' => 'nullable|string',
                'gm_info' => 'nullable|string',
                'ceo_info' => 'nullable|string',
                'sales_manager_info' => 'nullable|string',
                'sales_executive_info' => 'nullable|string',
                'main_specialty' => 'nullable|string',
                'bio' => 'nullable|string',
                'followers_count' => 'nullable|string',
                'engagement' => 'nullable|string',
                'assigned_user_id' => 'nullable|numeric|exists:users,id,deleted_at,NULL',
            ], [
                'required_unless' => 'The :attribute field is required.',
                'required_with' => 'The :attribute field is required.',
            ]);
            $contact['user_id'] = $this->user->id;
            $contact['gender_id'] = $request->gender_id;
            $contact['status'] = '0';
            $contact['assigned_user_id'] = $this->user->id;

            Contact::query()->create($contact);
        }

        if ($ignored_count) {
            $request->session()->flash('info', trans('content.excel_format_worng', ['count' => $ignored_count]));
        } elseif (isset($contacts) && count($contacts) == 0) {
            $request->session()->flash('info', trans('content.sheet_empty'));
        } else {
            $request->session()->flash('success', trans('content.added_successfully'));

            return redirect()->route('contacts.index');
        }

        return redirect()->back();
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-contact')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $contact = Contact::query()->where('id', $id);

        if (!$this->user->can('view-assign-contact')) {
            $contact->where(function ($query) use ($readonly) {
                $query->where('user_id', $this->user->id);
                if (!$readonly) {
                    $query->orWhere('assigned_user_id', $this->user->id);
                }
            });
        }

        $contact = $contact->first();

        abort_if(!$contact, 404);

        $unique_email = !User::query()->where('email', '=', $contact->email)->exists();

        $countries = Country::getCountries();

        $genders = Gender::getGenders();

        $logged_in_user_id = $this->user->id;

        $statuses = Contact::$statuses;

        return view('templates.crm.admin.contact.edit-' . $contact->contact_category, compact(
            'contact',
            'id',
            'countries',
            'logged_in_user_id',
            'readonly',
            'genders',
            'statuses',
            'unique_email'
        ));
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $rules = [
            'first_name' => 'required|string|alpha_spaces|max:50',
            'last_name' => 'required|string|alpha_spaces|max:50',
            'email' => 'nullable|max:191|email',
            'gender_id' => 'nullable|string|max:191',
            'phone' => 'nullable|string|max:191',
            'city' => 'nullable|string|max:191',
            'address' => 'nullable|string|max:191',
            'country' => 'required|string',
            'comment' => 'nullable|string',
            'channels' => 'nullable|string',
            'social_links' => 'nullable|string',
            'company_name' => 'nullable|string',
            'company_size' => 'nullable|string',
            'equity' => 'nullable|string',
            'website_url' => 'nullable|string',
            'capital' => 'nullable|string',
            'license_type_legal_status' => 'nullable|string',
            'gm_info' => 'nullable|string',
            'ceo_info' => 'nullable|string',
            'sales_manager_info' => 'nullable|string',
            'sales_executive_info' => 'nullable|string',
            'main_specialty' => 'nullable|string',
            'bio' => 'nullable|string',
            'followers_count' => 'nullable|string',
            'engagement' => 'nullable|string',
            'rate' => 'nullable',
        ];

        if ($request->get('email') != $contact->email) {
            $rules['email'] .= '|unique:contacts';
        }
        $this->validate(request(), $rules);

        $contact->user_id = $this->user->id;
        $contact->first_name = $request->get('first_name');
        $contact->last_name = $request->get('last_name');
        $contact->email = $request->get('email');
        $contact->gender_id = $request->get('gender_id');
        $contact->phone = $request->get('phone');
        $contact->city = $request->get('city');
        $contact->address = $request->get('address');
        $contact->country = $request->get('country') ?? $contact->country;
        $contact->comment = $request->get('comment');
        $contact->channels = $request->get('channels');
        $contact->social_links = $request->get('social_links');
        $contact->company_name = $request->get('company_name');
        $contact->company_size = $request->get('company_size');
        $contact->equity = $request->get('equity');
        $contact->website_url = $request->get('website_url');
        $contact->capital = $request->get('capital');
        $contact->license_type_legal_status = $request->get('license_type_legal_status');
        $contact->gm_info = $request->get('gm_info');
        $contact->ceo_info = $request->get('ceo_info');
        $contact->sales_manager_info = $request->get('sales_manager_info');
        $contact->sales_executive_info = $request->get('sales_executive_info');
        $contact->main_specialty = $request->get('main_specialty');
        $contact->bio = $request->get('bio');
        $contact->followers_count = $request->get('followers_count');
        $contact->engagement = $request->get('engagement');
        $contact->rate = $request->get('rate');
        $contact->status = $request->get('status');
        $contact->save();

        if (isset($_POST['create_contact_app'])) {
            $country = Country::query()->where('name', $contact->country)->first();
            $application_data = [
                'email' => $contact->email,
                'first_name' => $contact->first_name,
                'last_name' => $contact->last_name,
                'country' => $country->id ?? null,
                'phone' => $contact->phone,
                'post_code' => $country->phone_code ?? '',
            ];

            Application::createUserApplication($application_data, 'individual');
            $app_creation_message = trans('content.application') . ' ' . trans('content.created_successfully');
        }

        $request->session()->flash('success', $app_creation_message ?? trans('content.updated_successfully'));

        return redirect()->route('contacts.index');
    }

    public function destroy(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $contact->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function viewAssignContact($id)
    {
        $contact = Contact::findOrFail($id);

        $user_ids = Application::getBasedRoleApplicationsObj()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$account_manager_roles);
            });
        })->active()->with('user')->get();

        return view('templates.crm.admin.contact.view-assign-contact', compact('contact', 'id', 'user_ids'));
    }

    public function assignContact(Request $request, $id)
    {
        $contact = $this->validate(request(), [
            'assigned_user_id' => 'required|exists:users,id,deleted_at,NULL',
        ]);
        Contact::query()->where('id', $id)->update(['assigned_user_id' => $contact['assigned_user_id']]);

        return redirect()->route('contacts.index');
    }
}
