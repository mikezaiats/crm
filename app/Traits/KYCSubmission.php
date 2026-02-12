<?php

namespace App\Traits;

use App\Libraries\Manaf\Customers;
use App\Mail\UserInformationUpdated;
use App\Mail\UserInformationUpdatedCompliance;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\Role;
use App\Models\TemporaryData;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Fluent;
use Throwable;

trait KYCSubmission
{
    public bool $isDirty = false;

    public array $dirtyFields = [];

    /**
     * Computed property to determine if email and phone fields should be disabled.
     * Based on the existing KYC submission workflow:
     * - CS users can always edit email/phone
     * - Users editing their own unapproved account can edit email/phone
     * - Non-CS users editing someone else's unapproved account cannot edit email/phone
     * - Non-CS users editing approved accounts cannot edit email/phone
     */
    public function getShouldDisableEmailAndPhoneProperty(): bool
    {
        // CS users can always edit email/phone
        if ($this->isAuthCS()) {
            return false;
        }

        // Users editing their own unapproved account can edit email/phone (Case 2)
        if (auth()->user()->is($this->user) && !$this->user->can('approved-account')) {
            return false;
        }

        // All other cases: disable email/phone
        return true;
    }

    public function submit(): mixed
    {
        // Always validate current step rules before checking dirty state,
        // otherwise reopening the form (which resets isDirty) would bypass
        // validation and allow submitting with null required fields.
        $this->validate($this->stepRules($this->form));

        // Case 1: no changes made
        if (!$this->isDirty) {
            session()->flash('info', trans('content.no_changes_were_made'));

            return $this->redirectToRightLocation();
        }

        // Case 2: same user without approval
        if (auth()->user()->is($this->user) && !$this->user->can('approved-account')) {
            return $this->handleDefaultSubmission();
        }

        // Case 3: only password changed
        if ($this->isPasswordChangedOnly()) {
            return $this->handleDefaultSubmission();
        }

        // Case 4: unapproved account with pending verification order (employee who is not CS)
        if (!$this->user->can('approved-account') && !$this->isAuthCS() && $this->hasPendingVerificationOrder()) {
            return $this->handlePendingVerificationOrder();
        }

        // Case 5: unapproved account
        if (!$this->user->can('approved-account')) {
            if (!$this->isAuthCS()) {
                if ($this->isEmailOrPhoneNumberChanged()) {
                    return $this->handleNotAllowedChange('content.email_phone_change_not_allowed');
                }

                return $this->handleApprovedAccountWithPendingOrder();
            }

            return $this->handleDefaultSubmission();
        }

        // Case 6: approved now or was approved before
        if ($this->user->can('approved-account') || $this->wasPreviouslyApproved()) {
            if (!$this->isAuthCS()) {
                return $this->handleNotAllowedChange();
            }

            // CS updating approved account: only create order for JSC/Kenya entities
            if ($this->isUserUnderRestrictedRegulation()) {
                return $this->handleApprovedAccountWithPendingOrder();
            }

            return $this->handleDefaultSubmission();
        }

        // Fallback
        return $this->handleDefaultSubmission();
    }

    public function updated($name, $value): void
    {
        $this->isDirty = true;

        $this->dirtyFields[$name] = $value;
    }

    private function handleApprovedAccountWithPendingOrder(): mixed
    {
        $this->storePendingOrder();

        $this->clearTemp();

        if ($this->isAuthCS()) {
            session()->flash('info', trans('content.your_changes_has_been_submitted_successfully'));
        } else {
            session()->flash('info', trans('content.your_changes_will_be_reviewed_by_cs_team'));
        }

        return $this->redirectToRightLocation();
    }

    private function handleNotAllowedChange(string $translationKey = 'content.contact_cs_to_edit'): mixed
    {
        $this->clearTemp();

        session()->flash('info', trans($translationKey));

        return $this->redirectToRightLocation();
    }

    private function handlePendingVerificationOrder(): mixed
    {
        $this->clearTemp();

        session()->flash('info', trans('content.pending_verification_order_message'));

        return $this->redirectToRightLocation();
    }

    private function hasPendingVerificationOrder(): bool
    {
        return Order::query()
            ->where('user_id', $this->user->id)
            ->where('application_id', $this->user->application_id)
            ->where('status', Order::STATUS_PENDING)
            ->whereRelation('orderType', 'key', 'application_verification')
            ->exists();
    }

    private function handleDefaultSubmission(): mixed
    {
        $this->store();

        if ($this->user->can('access-jsc-regulation')) {
            $this->submitManaf($this->user);
        }

        $this->clearTemp();

        session()->flash('success', trans('content.profile_info_updated_successfully'));

        return $this->redirectToRightLocation();
    }

    private function wasPreviouslyApproved(): bool
    {
        $changeAppTypeOrder = Order::query()
            ->status(Order::STATUS_APPROVED)
            ->where('user_id', $this->user->id)
            ->where('application_id', $this->user->application_id)
            ->whereRelation('orderType', 'key', 'change_application_type')
            ->first();

        if (!$changeAppTypeOrder) {
            return false;
        }

        $extraData = new Fluent($changeAppTypeOrder->extra_data);

        return $extraData['old_app_approved_status'] == '2' &&
            $extraData['old_app_completed_status'] == '2';
    }

    private function isPasswordChangedOnly(): bool
    {
        $allowedFields = ['password'];
        $dirtyKeys = array_keys($this->dirtyFields);

        foreach ($dirtyKeys as $key) {
            if (!in_array($key, $allowedFields)) {
                return false;
            }
        }

        return auth()->user()->can('change-password-manage_application');
    }

    private function isEmailOrPhoneNumberChanged(): bool
    {
        $dirtyKeys = array_keys($this->dirtyFields);

        return in_array('email', $dirtyKeys) ||
            in_array('phone', $dirtyKeys) ||
            in_array('phone_number', $dirtyKeys) ||
            in_array('post_code', $dirtyKeys);
    }

    private function isAuthCS(): bool
    {
        return in_array(auth()->user()?->role?->name, array_merge(Role::$customer_services, Role::$admin_role));
    }

    private function isUserUnderRestrictedRegulation(): bool
    {
        return $this->user->can('access-jsc-regulation') || $this->user->can('access-africa-regulation');
    }

    private function redirectToRightLocation(): mixed
    {
        if (in_array(auth()->user()?->role?->name, Role::$client_roles)) {
            if (has_mobile_token()) {
                $this->dispatchBrowserEvent('onboardingCompleted');

                return null;
            }

            return redirect()->route('dashboard');
        }

        return redirect()->route('manage-applications.show', [
            $this->user->application_id,
            'application-information'
        ]);
    }

    private function submitManaf($user): void
    {
        if ($user->application->isEligibleForManaf()) {
            if ($user->application?->manafApplication) {
                $this->integrationWithManaf(
                    class: Customers::class,
                    object: $user->application,
                    method: 'update',
                    determine_by_method: true
                );
            } else {
                $this->integrationWithManaf(
                    class: Customers::class,
                    object: $user->application,
                    method: 'insert',
                    determine_by_method: true
                );
            }
        }
    }

    private function storePendingOrder(): void
    {
        // Filter source of fund multi answers before validation (same as store() method)
        if (property_exists($this, 'source_of_fund_multi_answers') && $this->source_of_fund_multi_answers) {
            $this->source_of_fund_multi_answers = array_filter($this->source_of_fund_multi_answers);
            foreach ($this->source_of_fund_multi_answers as $question_id => $answer) {
                $this->source_of_fund_multi_answers[$question_id] = array_filter($answer);
            }
        }

        $this->validate($this->stepRules(property_exists($this, 'tab') ? $this->tab : null));

        if ($this->user->can('access-jsc-regulation')) {
            $this->normalizeIdFields();
        }

        $order = $this->createOrUpdateOrder();

        $notRequiredKeys = $this->getNotRequiredKeys();

        $this->handleDocuments($order);

        [$old, $new] = $this->prepareOldAndNewData($notRequiredKeys);

        $this->handleSourceOfFund($old, $new, $order);

        $this->handleUserEligibility($old, $new, $order);

        $this->handleProfileInformationChanges($old, $new, $order);

        $this->notifyCompliance($order);
    }

    private function normalizeIdFields(): void
    {
        if ($this->citizenship_id == $this->joCountryId) {
            $this->serial_number = null;
        } else {
            $this->id_number = null;
        }
    }

    private function normalizeAnswers(array $answers): array
    {
        $values = [];

        foreach ($answers as $v) {
            if ($v === null || $v === '') {
                continue;
            }
            // cast to string for consistent comparison between DB (int) and request (string)
            $values[] = (string) $v;
        }

        $values = array_values(array_unique($values));
        sort($values, SORT_REGULAR);

        return $values;
    }

    private function createOrUpdateOrder(): Order
    {
        $affiliateWebsiteId = $this->affiliate_website_id ?? $this->user->application->affiliate_website_id;

        // If CS is making changes, assign to compliance; otherwise assign to Customer Service
        if ($this->isAuthCS()) {
            $assignedRole = Role::query()
                ->where('name', 'compliance')
                ->where(fn ($q) => $q->whereJsonContains('website_ids', (string) $affiliateWebsiteId)->orWhereJsonContains('website_ids', ['all']))
                ->first();
        } else {
            $assignedRole = Role::assigneeBasedWorkflow(
                'order',
                'update_profile_information',
                $affiliateWebsiteId
            );
        }

        $orderType = OrderType::query()
            ->where('key', 'update_profile_information')
            ->first();

        return Order::query()->updateOrCreate(
            [
                'user_id' => $this->user->id,
                'application_id' => $this->user->application_id,
                'order_type_id' => $orderType->id,
                'status' => Order::STATUS_PENDING,
            ],
            [
                'role_id' => $assignedRole->id ?? null,
                'executed_by' => auth()->id(),
                'ip_address' => ip_address(),
            ]
        );
    }

    private function getNotRequiredKeys(): array
    {
        return [
            'currentStep', 'multiSteps', 'dirtyFields', 'forms', 'form', 'numberOfSteps',
            'user', 'password', 'password_confirmation', 'userTitles',
            'countries', 'genders', 'marital_statuses', 'user_extra_id', 'professionalisms',
            'professionalism_titels', 'employment_data', 'affiliate_website_id', 'joCountryId',
            'professionalism_fields', 'provinces_ids', 'app_verification', 'id_wise_enabled',
            'docs_uploaded', 'docs_saved', 'optional_passport', 'other_docs',
            'source_of_fund_questions', 'user_identity_documents', 'residence',
            'front_id', 'back_id', 'optional_passport', 'other_docs',
            'ignored_proof_residence_ctes', 'business_provinces_ids',
            'is_jordanian', 'nationalities', 'data', 'app_strength', 'tabs',
            'new_holder_documents_container', 'new_holder_documents', 'edit_holder_documents',
            'user_documents', 'show_kra', 'show_affidavit', 'types', 'contact_method', 'politically_person_questions',
            'target_market_determination_question', 'questionnaire_for_client_risk',
            'user_eligibility' , 'user_eligibility_new' , 'user_eligibility_risk' , 'user_eligibility_answers_new',
            'user_eligibility_answers_risk' , 'passed_user_eligibility' , 'shouldBeTextAnswers' , 'shouldBeTextAnswersRisk',
            'user_eligibility_text_answers', 'user_eligibility_text_answers_risk', 'order_documents',
            'proof_of_residence_types', 'company_types', 'company_holders_owners', 'stepsStatus'
        ];
    }

    private function handleDocuments(Order $order): void
    {
        $documentFields = [
            // JSC
            'residence' => 'utility_bill',
            'front_id' => 'id_card_1',
            'back_id' => 'id_card_2',
            'optional_passport' => 'passport_2',
            'passport' => 'passport',
            'other_docs' => 'others',

            // Global
            'utility_bills' => 'utility_bill',
            'optional_utility_bills' => 'others',
            'other_document' => 'others',
            'company_authorization' => 'company_authorization',
            'company_proof_address' => 'company_proof_address',
            'company_operational_document' => 'company_operational_document',
            'certificate_of_incorporation' => 'certificate_of_incorporation',

            // Africa
            'kra' => 'kra',
        ];

        $oldDocs = $newDocs = [];

        foreach ($documentFields as $property => $key) {
            if (!property_exists($this, $property)) {
                continue;
            }

            if (!$this->{$property}) {
                continue;
            }

            $fileName = $this->storeFile($this->{$property}, 'storage/user-documents');
            $path = basename($fileName);

            $oldDocs['user_documents'][$key] = $this->user_identity_documents[$key] ?? null;
            $newDocs['user_documents'][$key] = $path;
        }

        if (blank($newDocs)) {
            return;
        }

        $oldDiff = $newDiff = [];

        foreach ($oldDocs as $docKey => $values) {
            $oldDiff[$docKey] = array_diff_assoc($values, $newDocs[$docKey]);
            $newDiff[$docKey] = array_diff_assoc($newDocs[$docKey], $values);
        }

        $this->saveTemporaryData('user_documents', $oldDiff, $newDiff, $order);
    }

    private function prepareOldAndNewData(array $notRequiredKeys): array
    {
        $new = new Fluent($this->except($notRequiredKeys));

        $newPhone = $new->get('phone', $new->get('phone_number'));

        $new['phone'] = implode('-', [$new['post_code'], $newPhone]);

        // JSC
        if (method_exists($this, 'initUserValues')) {
            $this->initUserValues($this->user);
        }

        // Global
        if (method_exists($this, 'getData')) {
            $this->getData($this->currentStep);
        }

        // Partner/Agent
        if (method_exists($this, 'fetch')) {
            $this->fetch($this->currentStep);
        }

        $old = new Fluent($this->except($notRequiredKeys));

        if ($old->get('proof_of_residence_type') == 'proof_of_residence') {
            $old['declaration_country'] = null;
        }

        $oldPhone = $old->get('phone', $old->get('phone_number'));
        $old['phone'] = implode('-', [$old['post_code'], $oldPhone]);

        unset($old['post_code'], $new['post_code']);

        return [$old->toArray(), $new->toArray()];
    }

    private function handleSourceOfFund(array $old, array $new, Order $order): void
    {
        $oldDiff = $newDiff = [];

        // 1) Single (non-checkbox) answers
        if (!empty($this->source_of_fund_answers)) {
            $oldAnswers = $old['source_of_fund_answers'] ?? [];
            $newAnswers = $new['source_of_fund_answers'] ?? [];

            // Normalize empty strings -> null to match original intention
            $oldSanitized = array_map(fn ($v) => $v === '' ? null : $v, $oldAnswers);
            $newSanitized = array_map(fn ($v) => $v === '' ? null : $v, $newAnswers);

            $singleOldDiff = array_diff_assoc($oldSanitized, $newSanitized);
            $singleNewDiff = array_diff_assoc($newSanitized, $oldSanitized);

            if (!blank($singleOldDiff)) {
                $oldDiff['source_of_fund_answers'] = $singleOldDiff;
            }
            if (!blank($singleNewDiff)) {
                $newDiff['source_of_fund_answers'] = $singleNewDiff;
            }
        }

        // 2) Multi (checkbox) answers: normalize both DB values and incoming values before comparing
        $multiRows = $this->user->userSourceOfFundAnswers()
            ->select('source_of_fund_question_id', 'source_of_fund_answer_id')
            ->whereHas('sourceOfFundQuestion', fn ($q) => $q->where('type', 'checkbox'))
            ->get();

        $dbGrouped = [];
        foreach ($multiRows as $row) {
            $qid = $row->source_of_fund_question_id;
            $dbGrouped[$qid][] = $row->source_of_fund_answer_id;
        }

        // normalized DB values (qid => sorted unique array of strings)
        $dbNormalized = [];
        foreach ($dbGrouped as $qid => $answers) {
            $dbNormalized[$qid] = $this->normalizeAnswers($answers);
        }

        // normalized incoming values (qid => sorted unique array of strings)
        $newNormalized = [];
        if (!empty($this->source_of_fund_multi_answers) && isset($new['source_of_fund_multi_answers'])) {
            foreach ($new['source_of_fund_multi_answers'] as $qid => $answers) {
                // answers may be keyed or indexed; normalizeAnswers handles both shapes
                $newNormalized[$qid] = $this->normalizeAnswers($answers);
            }
        }

        $allQids = array_unique(array_merge(array_keys($dbNormalized), array_keys($newNormalized)));

        foreach ($allQids as $qid) {
            $dbA = $dbNormalized[$qid] ?? [];
            $newA = $newNormalized[$qid] ?? [];

            if ($dbA === $newA) {
                continue;
            }

            if (!empty($dbA)) {
                $oldDiff['source_of_fund_multi_answers'][$qid] = array_values($dbA);
            }
            if (!empty($newA)) {
                $newDiff['source_of_fund_multi_answers'][$qid] = array_values($newA);
            }
        }

        if (!blank($oldDiff) || !blank($newDiff)) {
            $this->saveTemporaryData('source_of_income', $oldDiff, $newDiff, $order);
        }
    }

    private function handleUserEligibility(array $old, array $new, Order $order): void
    {
        $oldDiff = $newDiff = [];

        // 1) Single (non-checkbox) answers
        if (property_exists($this, 'user_eligibility_answers') && !empty($this->user_eligibility_answers)) {
            $oldAnswers = $old['user_eligibility_answers']->toArray() ?? [];
            $newAnswers = $new['user_eligibility_answers']->toArray() ?? [];

            // Normalize empty strings -> null to match original intention
            $oldSanitized = array_map(fn ($v) => $v === '' ? null : $v, $oldAnswers);
            $newSanitized = array_map(fn ($v) => $v === '' ? null : $v, $newAnswers);

            $singleOldDiff = array_diff_assoc($oldSanitized, $newSanitized);
            $singleNewDiff = array_diff_assoc($newSanitized, $oldSanitized);

            if (!blank($singleOldDiff)) {
                $oldDiff['user_eligibility_answers'] = $singleOldDiff;
            }
            if (!blank($singleNewDiff)) {
                $newDiff['user_eligibility_answers'] = $singleNewDiff;
            }
        }

        if (!blank($oldDiff) || !blank($newDiff)) {
            $this->saveTemporaryData('politically_person', $oldDiff, $newDiff, $order);
        }
    }

    private function handleProfileInformationChanges(array $old, array $new, Order $order): void
    {
        unset(
            $new['source_of_fund_answers'],
            $old['source_of_fund_answers'],
            $new['source_of_fund_multi_answers'],
            $old['source_of_fund_multi_answers'],
            $new['user_eligibility_answers'],
            $old['user_eligibility_answers'],
            $new['political_questions'],
            $old['political_questions'],
            $new['eligibility_question'],
            $old['eligibility_question'],
            $new['politically_person_answers'],
            $old['politically_person_answers'],
            $new['politically_person_multi_answers'],
            $old['politically_person_multi_answers'],
            $new['proof_of_residence_types'],
            $old['proof_of_residence_types'],
            $new['phone_number'],
            $old['phone_number'],
            $old['professionalism_titles'],
            $new['professionalism_titles'],
        );

        if (blank($new)) {
            return;
        }

        $oldValues = array_diff_assoc($old, $new);
        $newValues = array_diff_assoc($new, $old);

        // Key remapping
        $keyMap = [
            'professionalism' => 'professionalism_id',
            'province' => 'province_id',
            'passport_number' => 'passport_id',
            'business_sector' => 'business_sector_id',
            'business_facility_name' => 'institution_name',
            'business_country' => 'business_country_id',
            'show_beneficiary_name' => 'trading_on_behalf',
            'show_political_position_name' => 'politically_person',
            'id_card_number' => 'document_number',
            'place_of_residence' => 'country_id',
            'country' => 'country_id',
        ];

        foreach (array_keys($newValues) as $key) {
            if (array_key_exists($key, $keyMap)) {
                $oldValues[$keyMap[$key]] = $oldValues[$key];
                $newValues[$keyMap[$key]] = $newValues[$key];
                unset($oldValues[$key], $newValues[$key]);
            }
        }

        if (!blank($oldValues) || !blank($newValues)) {
            $this->saveTemporaryData('profile_information', $oldValues, $newValues, $order);
        }
    }

    private function saveTemporaryData(string $table, array $old, array $new, Order $order): void
    {
        $temp = TemporaryData::firstOrNew([
            'user_id' => $this->user->id,
            'table_name' => $table,
        ]);

        $currentOld = json_decode($temp->old, true) ?? [];
        $currentNew = json_decode($temp->new, true) ?? [];

        $temp->fill([
            'user_id' => $this->user->id,
            'application_id' => $this->user->application_id,
            'table_name' => $table,
            'ip_address' => ip_address(),
            'order_id' => $order->id,
            'old' => json_encode(array_merge($currentOld, $old)),
            'new' => json_encode(array_merge($currentNew, $new)),
        ])->save();
    }

    private function notifyCompliance(Order $order): void
    {
        try {
            $role = $order->role;
            if ($role && $role->department_email && $role->name == 'compliance') {
                Mail::to($role->department_email)
                    ->locale('en')
                    ->send(new UserInformationUpdatedCompliance($this->user, 'en'));
            } else {
                $notify_roles = Role::notificationListBasedWorkflow(
                    category: 'order',
                    type: 'update_profile_information',
                    affiliate_website_id: $this->user->application->affiliate_website_id
                );

                if (!blank($notify_roles)) {
                    Mail::to($notify_roles)->locale('en')
                        ->send(new UserInformationUpdated($this->user, authUser: auth()->user(), lang: 'en'));
                }
            }
        } catch (Throwable $e) {
        }
    }
}
