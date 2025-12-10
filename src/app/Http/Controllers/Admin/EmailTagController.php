<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\EmailTag;
use App\Models\ErrorLog;
use App\Models\OrderType;
use Illuminate\Http\Request;
use App\Models\EmailTagSubType;
use Illuminate\Validation\Rule;
use App\Models\AffiliateWebsite;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;
use App\Models\ContactRequestSubject;
use App\Models\TransactionType;
use App\Repositories\Interfaces\RoleRepositoryInterface;

class EmailTagController extends Controller
{
    public function index(Request $request, $export = 0, $language = null)
    {
        $affiliate_websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        $email_tags = EmailTag::query();

        if ($request->has('id')) {
            $email_tags->id($request->get('id'));
        }

        if ($request->has('type')) {
            $email_tags->type($request->get('type'));
        }

        if ($request->has('key')) {
            $email_tags->key($request->get('key'));
        }

        if ($request->has('content')) {
            $email_tags->content($request->get('content'));
        }

        if ($request->has('affiliate_website')) {
            $email_tags->affiliateWebsite($request->get('affiliate_website'));
        }

        if ($export) {
            return $email_tags;
        }

        $email_tags = $email_tags->latest('id')->paginate();

        return view('templates.crm.admin.email_tag.index', compact('email_tags', 'request', 'affiliate_websites'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'email_tag_sheets',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Email Tags',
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

    public function create()
    {
        $types = EmailTag::$types;

        $affiliate_websites = AffiliateWebsite::all();

        $departments = resolve(RoleRepositoryInterface::class)->getAllIsDepartment();

        return view('templates.crm.admin.email_tag.create', compact('types', 'affiliate_websites', 'departments'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'key' => 'required|string|max:191|unique:email_tags,key,NULL,id,deleted_at,NULL',
            'type' => 'required|string|max:191',
            'text' => 'required|string|max:15000',
            'type_id' => Rule::requiredIf(in_array($request->type, ['order', 'ticket', 'transaction'])),
            'websites_ids' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'department_ids' => 'nullable|exists:roles,id,deleted_at,NULL',
        ]);

        $email = EmailTag::create([
            'key' => $request->key,
            'type' => $request->type,
            'text' => $request->text,
            'websites_ids' => $request->websites_ids,
            'department_ids' => $request->department_ids,
        ]);

        if ($request->type_id) {
            if ($request->type == 'order') {
                $model_name = OrderType::class;
            } elseif ($request->type == 'ticket') {
                $model_name = ContactRequestSubject::class;
            } elseif ($request->type == 'transaction') {
                $model_name = TransactionType::class;
            }

            EmailTagSubType::query()->create([
                'email_tag_id' => $email->id,
                'model_id' => $request->type_id,
                'model_type' => $model_name,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('email-tags.index')->with('success', trans('content.added_successfully'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        $email = EmailTag::with('emailTagSubType.emailTagSubTypeMorph')->findOrFail($id);

        if (!auth()->user()?->can('edit-email_tags')) {
            $readonly = 'disabled';
        }

        return $this->edit($email, $readonly, $locale);
    }

    public function edit($email, $readonly, $locale = 'en')
    {
        $types = EmailTag::$types;

        $email->translationObject($locale);

        $affiliate_websites = AffiliateWebsite::all();

        $departments = resolve(RoleRepositoryInterface::class)->getAllIsDepartment();

        $translatable_fields = $email->getTranslatable();

        return view('templates.crm.admin.email_tag.edit', compact('email', 'readonly', 'types', 'translatable_fields', 'affiliate_websites', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $email = EmailTag::findOrFail($id);

        $rules['text'] = 'required|string|max:15000';

        if ($request->get('locale') == config('app.default_locale')) {
            $rules += [
                'key' => 'required|string|max:191|unique:email_tags,key,'.$id.',id,deleted_at,NULL',
                'type' => 'required|string|max:191',
                'type_id' => Rule::requiredIf(in_array($request->type, ['order', 'ticket', 'transaction'])),
                'websites_ids' => 'nullable|exists:affiliate_websites,id,deleted_at,NULL',
                'department_ids' => 'nullable|exists:roles,id,deleted_at,NULL',
            ];
        }

        $this->validate(request(), $rules);

        $email->key = $request->key;
        $email->type = $request->type;
        $email->text = $request->text;
        $email->websites_ids = $request->websites_ids ?? [];
        $email->department_ids = $request->department_ids ?? [];
        $email->locale = $request->get('locale');
        $email->save();

        if ($request->get('locale') == config('app.default_locale')) {
            if ($request->type_id) {
                if ($request->type == 'order') {
                    $model_name = OrderType::class;
                } elseif ($request->type == 'ticket') {
                    $model_name = ContactRequestSubject::class;
                } elseif ($request->type == 'transaction') {
                    $model_name = TransactionType::class;
                }

                EmailTagSubType::updateOrCreate([
                    'email_tag_id' => $email->id,
                ], [
                    'model_id' => $request->type_id,
                    'model_type' => $model_name,
                ]);
            } else {
                EmailTagSubType::query()->where('email_tag_id', $email->id)->delete();
            }
        }

        return redirect()->back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $email = EmailTag::findOrFail($id);

        $email->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function getEmailTags(Request $request)
    {
        $sub_type = $request->get('sub_type');

        if ($request->type == 'order') {
            $typeObj = OrderType::query()->where('key', $sub_type)->first();
        } elseif ($request->type == 'ticket') {
            $typeObj = ContactRequestSubject::query()->where('subject', $sub_type)->first();
        } elseif ($request->type == 'transaction') {
            $typeObj = TransactionType::query()->where('key', $sub_type)->first();
        }

        $type_class = null;
        $type_id = optional($typeObj)->id;
        if ($type_id) {
            $type_class = $typeObj !== null ? get_class($typeObj) : self::class;
        }

        $email_tags = EmailTag::query()
            ->where('type', $request->type)
            ->whereJsonContains('websites_ids', (string) $request->entity_id)
            ->where(function ($d) use ($request) {
                $d->whereJsonContains('department_ids', (string) $request->role_id)
                    ->orWhereJsonLength('department_ids', 0)
                    ->orWhereNull('department_ids');
            })
            ->where(function ($sub) use ($type_id, $type_class) {
                $sub->whereHas('emailTagSubType', function ($o) use ($type_id, $type_class) {
                    $o->where('model_id', (string) $type_id);
                    $o->where('model_type', $type_class);
                });
                $sub->orWhereDoesntHave('emailTagSubType');
            })
            ->pluck('key', 'id')->toArray();

        return response(['email_tags' => $email_tags]);
    }
}
