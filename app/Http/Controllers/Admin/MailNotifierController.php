<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\AppType;
use App\Models\Country;
use App\Models\Transaction;
use App\Models\MailNotifier;
use Illuminate\Http\Request;
use App\Models\PaymentGateway;
use App\Models\RegulationEntity;
use App\Http\Controllers\Controller;
use App\Jobs\SendNotificationToUsersJob;

class MailNotifierController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $mail_notifiers = MailNotifier::query();

        if ($request->has('title')) {
            $mail_notifiers->title($request->get('title'));
        }

        $mail_notifiers = $mail_notifiers->latest('id')->paginate();

        $statuses = MailNotifier::$statuses;

        $entities = RegulationEntity::getRegulationEntities();

        return view('templates.crm.admin.mail_notifier.index', compact(
            'mail_notifiers',
            'statuses',
            'request',
            'entities'
        ));
    }

    public function create()
    {
        $statuses = MailNotifier::$statuses;

        $filters = MailNotifier::$filters;

        $entities = RegulationEntity::getRegulationEntities();

        $app_type_ids = AppType::query()
            ->whereIn('name', AppType::$registrable)
            ->pluck('display_name', 'id')
            ->toArray();

        $payment_gateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        return view(
            'templates.crm.admin.mail_notifier.create',
            compact(
                'filters',
                'entities',
                'app_type_ids',
                'countries',
                'statuses',
                'payment_gateways',
            )
        );
    }

    public function store(Request $request)
    {
        $mail_notifier = $this->validate(request(), [
            'title' => 'required|string|max:191',
            'message' => 'required|string|max:100000',
            'status' => 'required|in:' . implode(',', array_keys(MailNotifier::$statuses)),
            'filters' => 'nullable|array|in:' . implode(',', (array) MailNotifier::$filters),
            'websites' => 'nullable|array',
            'app_types' => 'nullable|array',
            'countries' => 'nullable|array',
            'payment_gateways' => 'nullable|array',
        ]);

        $mail_notifier['websites'] = isset($mail_notifier['websites']) ? json_encode($mail_notifier['websites']) : json_encode([]);
        $mail_notifier['countries'] = isset($mail_notifier['countries']) ? json_encode($mail_notifier['countries']) : json_encode([]);
        $mail_notifier['app_types'] = isset($mail_notifier['app_types']) ? json_encode($mail_notifier['app_types']) : json_encode([]);
        $mail_notifier['payment_gateways'] = isset($mail_notifier['payment_gateways']) ? json_encode($mail_notifier['payment_gateways']) : json_encode([]);
        $mail_notifier['filters'] = isset($mail_notifier['filters']) ? json_encode($mail_notifier['filters']) : json_encode([]);

        $new_mail = MailNotifier::query()->create($mail_notifier);

        // get target users
        $new_mail->target = $this->getTargetUsers($new_mail, true);
        $new_mail->save();

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('mail-notifiers.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-mail_notifier')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $mail_notifier = MailNotifier::findOrFail($id);

        if ($mail_notifier->has_notified) {
            $readonly = 'disabled';
        }

        $filters = MailNotifier::$filters;

        $statuses = MailNotifier::$statuses;

        $entities = RegulationEntity::getRegulationEntities();

        $payment_gateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        $app_types = AppType::query()->whereIn('name', ['individual', 'joint', 'corporate', 'demo', 'agent', 'whitelabel'])->pluck('display_name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $mail_notifier->translationObject($locale);

        $obj = new MailNotifier();

        $translatable_fields = $obj->getTranslatable();

        return view(
            'templates.crm.admin.mail_notifier.edit',
            compact(
                'mail_notifier',
                'statuses',
                'filters',
                'entities',
                'app_types',
                'countries',
                'translatable_fields',
                'readonly',
                'payment_gateways'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $mail_notifier = MailNotifier::findOrFail($id);

        $rules = [
            'title' => 'required|string|max:191',
            'message' => 'required|string|max:100000',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['status'] = 'required|in:' . implode(',', array_keys(MailNotifier::$statuses));
            $rules['websites'] = 'nullable|array';
            $rules['filters'] = 'nullable|array|in:' . implode(',', (array) MailNotifier::$filters);
            $rules['countries'] = 'nullable|array';
            $rules['app_types'] = 'nullable|array';
            $rules['payment_gateways'] = 'nullable|array';
        }

        $validated_data = $this->validate(request(), $rules);

        $mail_notifier->title = $validated_data['title'];
        $mail_notifier->message = $validated_data['message'];
        $mail_notifier->websites = isset($validated_data['websites']) ? json_encode($validated_data['websites']) : json_encode([]);
        $mail_notifier->countries = isset($validated_data['countries']) ? json_encode($validated_data['countries']) : json_encode([]);
        $mail_notifier->app_types = isset($validated_data['app_types']) ? json_encode($validated_data['app_types']) : json_encode([]);
        $mail_notifier->filters = isset($validated_data['filters']) ? json_encode((array) $validated_data['filters']) : json_encode([]);
        $mail_notifier->payment_gateways = isset($validated_data['payment_gateways']) ? json_encode($validated_data['payment_gateways']) : json_encode([]);
        $mail_notifier->status = $request->get('status');
        $mail_notifier->locale = $request->get('locale');
        $mail_notifier->target = $this->getTargetUsers($mail_notifier, true);
        $mail_notifier->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $mail_notifier = MailNotifier::findOrFail($id);
        $mail_notifier->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function sendEmail($id)
    {
        $mail_notifier = MailNotifier::findOrFail($id);

        $userIds = $this->getTargetUsers($mail_notifier);

        if (count($userIds) !== (int) $mail_notifier->target) {
            $mail_notifier->target = count($userIds);
        }

        foreach (array_chunk($userIds, 500) as $chunk) {
            dispatch(new SendNotificationToUsersJob($chunk, $mail_notifier));
        }

        $mail_notifier->has_notified = true;
        $mail_notifier->save();

        return redirect()->back()->with('success', 'Notification sent successfully');
    }

    private function getTargetUsers(MailNotifier $mail_notifier, $count_only = false)
    {
        $users = User::query();

        $countries = json_decode($mail_notifier->countries);
        if (!empty($countries)) {
            $users->country($countries);
        }

        $app_types = json_decode($mail_notifier->app_types);
        if (!empty($app_types)) {
            $users->whereHas('application', function ($query) use ($app_types) {
                $query->whereIn('app_type_id', $app_types);
            });
        }

        $payment_gateways = json_decode($mail_notifier->payment_gateways);
        if (!empty($payment_gateways)) {
            $users->whereHas('application', function ($query) use ($payment_gateways) {
                $query->whereHas('transaction', function ($query) use ($payment_gateways) {
                    $query->where('status', Transaction::STATUS_APPROVED)->whereIn('source', $payment_gateways);
                });
            });
        }

        $websites = json_decode($mail_notifier->websites);
        if (!empty($websites)) {
            $users->regulation($websites);
        }

        $filters = array_values(json_decode($mail_notifier->filters));
        if (in_array('has_deposited', $filters)) {
            $users->whereHas('application', function ($query) {
                $query->whereHas('transaction', function ($query) {
                    $query->whereHas('transactionType', function ($query) {
                        $query->keys(['deposit','deposit_correction'])->where('status', Transaction::STATUS_APPROVED);
                    });
                });
            });
        }

        if (in_array('has_trading_account', $filters)) {
            $users->whereHas('application', function ($query) {
                $query->hasReal();
            });
        }

        if (in_array('archived', $filters)) {
            $users->whereHas('application', function ($query) {
                $query->whereHas('archivedApplication')->whereDoesntHave('disabledApplication');
            });
        } else {
            $users->whereHas('application', function ($query) {
                $query->whereDoesntHave('archivedApplication')->whereDoesntHave('disabledApplication');
            });
        }

        if ($count_only) {
            return $users->count();
        }

        return $users->pluck('id')->toArray();
    }
}
