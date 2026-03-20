<?php

namespace App\Jobs;

use App\Integrations\IDWise\DTOs\JourneyResult;
use App\Mail\NotifyMismatchInfo;
use App\Mail\RegisterWelcome;
use App\Models\Application;
use App\Models\FlagType;
use App\Models\Gender;
use App\Models\Role;
use App\Models\User;
use App\Models\UserExtra;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Fluent;
use App\Traits\TracksJobMemory;

class StoreIDWiseMissingProfileInfoJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    private const EXTRACTABLE_DOCUMENTS = [
        'Identity Card',
        'Driving Licence',
        'Residence Permit',
        'Passport',
        'Military ID',
    ];

    private const ARABIC_FIELDS = ['first_name_ar', 'second_name_ar', 'third_name_ar', 'last_name_ar'];

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected int   $userId,
        protected JourneyResult $journeyResult
    ) {
        $this->onQueue(config('queue.queues_names.web.third_party'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->startMemoryTracking();
        try {
            if (blank($this->journeyResult->applicant) || blank($this->journeyResult->documents)) {
                return;
            }

            $user = $this->loadUser();
            if (!$user) {
                return;
            }

            $documentsData = $this->extractDocumentsData();
            if (!$documentsData) {
                return;
            }

            $this->processProfileUpdate($user, $documentsData);
        } finally {
            $this->stopMemoryTracking();
        }
    }

    /**
     * Load user with necessary relationships
     */
    private function loadUser(): ?User
    {
        return User::query()
            ->with([
                'application.appType:id,name',
                'application.affiliateWebsite',
                'language:id,abbreviation',
                'userExtra',
                'gender:id,name',
            ])
            ->find($this->userId);
    }

    /**
     * Extract and normalize document data from journey
     */
    private function extractDocumentsData(): ?Fluent
    {
        $documentData = collect($this->journeyResult->documents)
            ->whereIn('documentType', self::EXTRACTABLE_DOCUMENTS)
            ->pluck('extractedFields')
            ->first();

        if (blank($documentData)) {
            return null;
        }

        $normalizedData = collect($documentData)
            ->mapWithKeys(fn ($item, $key) => [str($key)->lower()->snake()->toString() => $item['value']])
            ->toArray();

        $fluent = new Fluent($normalizedData);

        return blank($fluent->toArray()) ? null : $fluent;
    }

    /**
     * Process profile update with document data
     */
    private function processProfileUpdate(User $user, Fluent $documentsData): void
    {
        $fieldsMapping = $this->getFieldsMapping($user, $user->userExtra, $documentsData);

        $mismatches = [];
        $userProfile = ['user' => [], 'userExtra' => []];

        foreach ($fieldsMapping as $mapping) {
            if (blank($mapping['idWiseValue'])) {
                continue;
            }

            // Check for mismatches
            if ($mismatch = $this->detectMismatch($mapping)) {
                $mismatches[$mismatch['field']] = $mismatch['message'];
            }

            // Prepare updates for blank fields
            if (blank($mapping['currentValue'])) {
                $value = $this->transformFieldValue($mapping);
                if ($value !== null) {
                    $userProfile[$mapping['source']][$mapping['field']] = $value;
                }
            }
        }

        $this->createMismatchFlag($user, $mismatches);
        $this->updateUserProfile($user, $userProfile);
        $this->sendWelcomeEmailIfNeeded($user, $userProfile);
    }

    /**
     * Detect mismatch between current and IDWise values
     */
    private function detectMismatch(array $mapping): ?array
    {
        $currentValue = $mapping['currentValue'];
        $idWiseValue = $mapping['idWiseValue'];

        if (blank($currentValue) || mb_strtolower($currentValue) === mb_strtolower($idWiseValue)) {
            return null;
        }

        // Normalize values by removing punctuation and extra spaces
        $normalizedCurrent = preg_replace('/[^\p{L}\p{N}\s]/u', '', $currentValue);
        $normalizedIdWise = preg_replace('/[^\p{L}\p{N}\s]/u', '', $idWiseValue);

        // Also normalize by removing all spaces for comparison
        $normalizedCurrentNoSpaces = preg_replace('/\s+/', '', $normalizedCurrent);
        $normalizedIdWiseNoSpaces = preg_replace('/\s+/', '', $normalizedIdWise);

        // Check if values match after normalization (with or without spaces) or if IDWise value is a substring
        $isMatch = mb_strtolower($normalizedCurrent) === mb_strtolower($normalizedIdWise);
        $isMatchNoSpaces = mb_strtolower($normalizedCurrentNoSpaces) === mb_strtolower($normalizedIdWiseNoSpaces);
        $isSubstring = mb_stripos($normalizedCurrent, $normalizedIdWise) !== false;
        $isSubstringNoSpaces = mb_stripos($normalizedCurrentNoSpaces, $normalizedIdWiseNoSpaces) !== false;

        if ($isMatch || $isMatchNoSpaces || $isSubstring || $isSubstringNoSpaces) {
            return null;
        }

        $displayField = $mapping['field'] === 'gender_id' ? 'gender' : $mapping['field'];

        return [
            'field' => $displayField,
            'message' => "Current: {$currentValue}, IDWise: {$idWiseValue}",
        ];
    }

    /**
     * Transform field value based on mapping configuration
     */
    private function transformFieldValue(array $mapping): mixed
    {
        $idWiseValue = $mapping['idWiseValue'];

        if (isset($mapping['transform']) && $mapping['transform'] === 'gender') {
            return Gender::query()
                ->where('name', strtolower($idWiseValue))
                ->value('id');
        }

        return $mapping['shouldHeadline']
            ? str($idWiseValue)->lower()->headline()->toString()
            : $idWiseValue;
    }

    /**
     * Create mismatch flag and notify relevant roles
     */
    private function createMismatchFlag(User $user, array $mismatches): void
    {
        if (empty($mismatches) || $user->isAnonymous()) {
            return;
        }

        $mismatchDetails = '<ul class="mb-0">' . implode('', array_map(
            fn ($field, $details) => "<li><strong>{$field}:</strong> {$details}</li>",
            array_keys($mismatches),
            $mismatches
        )) . '</ul>';

        FlagType::query()->updateOrCreate([
            'model_id' => $user->application_id,
            'title' => 'Mismatch Info',
            'color' => 0,
            'model_type' => Application::class,
        ], [
            'comment' => "<p>The following fields have mismatches between current data and ID verification:</p>{$mismatchDetails}",
        ]);

        // Send notification emails to relevant roles
        $this->sendMismatchNotificationEmails($user, $mismatches);
    }

    /**
     * Send mismatch notification emails to relevant roles
     */
    private function sendMismatchNotificationEmails(User $user, array $mismatches): void
    {
        $affiliateWebsiteId = $user->application?->affiliate_website_id ?? site_current()?->id;

        $roleKeys = ['jr-customer-service', 'jr-payment-analyst', 'compliance'];

        // Get all role emails in one query
        $emailRecipients = Role::query()
            ->whereIn('name', $roleKeys)
            ->whereNotNull('department_email')
            ->where(fn ($query) => $query->whereJsonContains('website_ids', (string) $affiliateWebsiteId)
                ->orWhereJsonContains('website_ids', ['all']))
            ->pluck('department_email')
            ->unique()
            ->filter()
            ->toArray();

        if (empty($emailRecipients)) {
            return;
        }

        $lang = 'en';

        dispatch(
            new MailingJob(
                to: $emailRecipients,
                mailer: new NotifyMismatchInfo(user: $user, mismatches: $mismatches, lang: $lang),
                locale: $lang
            )
        );
    }

    /**
     * Update user profile with new data
     */
    private function updateUserProfile(User $user, array $userProfile): void
    {
        if (!blank($userData = array_filter(data_get($userProfile, 'user')))) {
            $user->update($userData);
        }

        if (!blank($userExtraData = array_filter(data_get($userProfile, 'userExtra')))) {
            $user->userExtra->update($userExtraData);
        }
    }

    /**
     * Send welcome email if name was updated
     */
    private function sendWelcomeEmailIfNeeded(User $user, array $userProfile): void
    {
        $hasNameUpdate = !blank(data_get($userProfile, 'user.first_name'))
            || !blank(data_get($userProfile, 'user.last_name'));

        if (!$hasNameUpdate) {
            return;
        }

        // If client uploads documents before completing registration,
        // send welcome email after updating the name (mobile case)
        dispatch(new RegisterWithLegalDocumentsJob(
            userObj: $user,
            mailer: new RegisterWelcome(user: $user, userLocale: $user->language?->abbreviation ?? 'en'),
            appType: $user->application->appType->name
        ))->onQueue(config('queue.queues_names.web.notify'));
    }

    /**
     * Detect language based on character set
     */
    private function detectLanguage(string $name): ?string
    {
        if (preg_match('/[\x{0600}-\x{06FF}]/u', $name)) {
            return 'ar';
        }

        if (preg_match('/[a-zA-Z]/', $name)) {
            return 'en';
        }

        return null;
    }

    /**
     * Get fields mapping for comparison and update
     */
    private function getFieldsMapping(User $user, ?UserExtra $userExtra, Fluent $documentData): array
    {
        if (!$userExtra) {
            $userExtra = UserExtra::query()
                ->firstOrCreate(['user_id' => $user->id]);
        }

        // Build name fields from full_name if needed
        $this->buildNameFieldsFromFullNameIfNeeded($documentData);

        // Split first_name if it contains multiple names and no father/grandfather names exist
        $this->splitFirstNameIfNeeded($documentData);

        // Detect user's current name language
        $userFirstNameLanguage = !blank($user->first_name) ? $this->detectLanguage($user->first_name) : 'en';
        $userLastNameLanguage = !blank($user->last_name) ? $this->detectLanguage($user->last_name) : 'en';

        // Determine which IDWise fields to use based on user's language
        $idWiseFirstName = $userFirstNameLanguage === 'en'
            ? $documentData->first_name
            : $documentData->first_name_native;

        $idWiseLastName = $userLastNameLanguage === 'en'
            ? $documentData->last_name
            : $documentData->last_name_native;

        // Check if user is under JSC entity
        $isJscEntity = $user->application?->affiliateWebsite?->iso === 'jo';

        // Build base fields
        $fields = [
            ['source' => 'user', 'field' => 'first_name', 'currentValue' => $user->first_name, 'idWiseValue' => $idWiseFirstName, 'shouldHeadline' => true],
            ['source' => 'user', 'field' => 'last_name', 'currentValue' => $user->last_name, 'idWiseValue' => $idWiseLastName, 'shouldHeadline' => true],
            ['source' => 'user', 'field' => 'birthdate', 'currentValue' => $user->birthdate, 'idWiseValue' => $documentData->birth_date, 'shouldHeadline' => false],
            ['source' => 'user', 'field' => 'gender_id', 'currentValue' => $user->gender?->name, 'idWiseValue' => $documentData->sex, 'shouldHeadline' => true, 'transform' => 'gender'],
            ['source' => 'userExtra', 'field' => 'first_name_en', 'currentValue' => $userExtra->first_name_en, 'idWiseValue' => $documentData->first_name_native_2 ?? $documentData->first_name, 'shouldHeadline' => true],
            ['source' => 'userExtra', 'field' => 'second_name_en', 'currentValue' => $userExtra->second_name_en, 'idWiseValue' => $documentData->father_name_native_2 ?? $documentData->father_name, 'shouldHeadline' => true],
            ['source' => 'userExtra', 'field' => 'third_name_en', 'currentValue' => $userExtra->third_name_en, 'idWiseValue' => $documentData->grandfather_name_native_2 ?? $documentData->grandfather_name, 'shouldHeadline' => true],
            ['source' => 'userExtra', 'field' => 'last_name_en', 'currentValue' => $userExtra->last_name_en, 'idWiseValue' => $documentData->last_name_native_2 ?? $documentData->last_name, 'shouldHeadline' => true],
            ['source' => 'userExtra', 'field' => 'mother_name', 'currentValue' => $userExtra->mother_name, 'idWiseValue' => $documentData->mother_name ?? $documentData->mother_name_native, 'shouldHeadline' => true],
        ];

        // Add JSC entity-specific fields
        if ($isJscEntity) {
            $fields = array_merge($fields, [
                ['source' => 'userExtra', 'field' => 'id_number', 'currentValue' => $userExtra->id_number, 'idWiseValue' => $documentData->personal_number, 'shouldHeadline' => false],
                ['source' => 'userExtra', 'field' => 'document_number', 'currentValue' => $userExtra->document_number, 'idWiseValue' => $documentData->document_number, 'shouldHeadline' => false],
                ['source' => 'userExtra', 'field' => 'expiry_date', 'currentValue' => $userExtra->expiry_date, 'idWiseValue' => $documentData->expiry_date, 'shouldHeadline' => false],
            ]);
        }

        // Add Arabic-specific fields only if explicitly provided by IDWise
        // This ensures we don't incorrectly fill Arabic fields for Persian/Farsi/Urdu users
        $fields = array_merge($fields, $this->buildArabicFields($userExtra, $documentData));

        return $fields;
    }

    /**
     * Build Arabic-specific fields if available in document data
     */
    private function buildArabicFields(UserExtra $userExtra, Fluent $documentData): array
    {
        $hasExplicitArabicData = collect(self::ARABIC_FIELDS)
            ->some(fn ($field) => !blank($documentData->$field));

        if (!$hasExplicitArabicData) {
            return [];
        }

        return collect(self::ARABIC_FIELDS)
            ->filter(fn ($field) => !blank($documentData->$field))
            ->map(fn ($field) => [
                'source' => 'userExtra',
                'field' => $field,
                'currentValue' => $userExtra->$field,
                'idWiseValue' => $documentData->$field,
                'shouldHeadline' => true,
            ])
            ->values()
            ->toArray();
    }

    /**
     * Split multi-word first name into individual name components
     */
    private function splitFirstNameIfNeeded(Fluent $documentData): void
    {
        $hasFatherName = $this->hasNameField($documentData, 'father_name');
        $hasGrandfatherName = $this->hasNameField($documentData, 'grandfather_name');

        // If both father and grandfather names exist, no need to split
        if ($hasFatherName && $hasGrandfatherName) {
            return;
        }

        // Process each name variant
        $this->splitNameField($documentData, 'first_name', 'father_name', 'grandfather_name', $hasFatherName, $hasGrandfatherName);
        $this->splitNameField($documentData, 'first_name_native', 'father_name_native', 'grandfather_name_native', $hasFatherName, $hasGrandfatherName);
        $this->splitNameField($documentData, 'first_name_native_2', 'father_name_native_2', 'grandfather_name_native_2', $hasFatherName, $hasGrandfatherName);
    }

    /**
     * Check if a name field exists in any variant
     */
    private function hasNameField(Fluent $documentData, string $baseFieldName): bool
    {
        return !blank($documentData->$baseFieldName)
            || !blank($documentData->{$baseFieldName . '_native'})
            || !blank($documentData->{$baseFieldName . '_native_2'});
    }

    /**
     * Split a single name field into components
     */
    private function splitNameField(
        Fluent $documentData,
        string $firstNameField,
        string $fatherNameField,
        string $grandfatherNameField,
        bool   $hasFatherName,
        bool   $hasGrandfatherName
    ): void {
        if (blank($documentData->$firstNameField)) {
            return;
        }

        $nameParts = preg_split('/\s+/', trim($documentData->$firstNameField));
        $partsCount = count($nameParts);

        if ($partsCount <= 1) {
            return;
        }

        // First part is the actual first name
        $documentData->$firstNameField = $nameParts[0];

        // Second part becomes father name if missing
        if (!$hasFatherName && $partsCount > 1) {
            $documentData->$fatherNameField = $nameParts[1];
        }

        // Third part becomes grandfather name if missing
        if (!$hasGrandfatherName && $partsCount > 2) {
            $documentData->$grandfatherNameField = $nameParts[2];
        }
    }

    /**
     * Build name fields from full_name if needed
     */
    private function buildNameFieldsFromFullNameIfNeeded(Fluent $fields): void
    {
        $this->parseFullName($fields, 'full_name', 'first_name', 'last_name', 'father_name', 'grandfather_name');
        $this->parseFullName($fields, 'full_name_native', 'first_name_native', 'last_name_native', 'father_name_native', 'grandfather_name_native');
    }

    /**
     * Parse full name into individual components
     */
    private function parseFullName(
        Fluent $fields,
        string $fullNameField,
        string $firstNameField,
        string $lastNameField,
        string $fatherNameField,
        string $grandfatherNameField
    ): void {
        if (blank($fields[$fullNameField])) {
            return;
        }

        $nameParts = preg_split('/\s+/', trim($fields[$fullNameField]));
        $partsCount = count($nameParts);

        if ($partsCount === 0) {
            return;
        }

        // Check if existing first_name has multiple words (needs overwriting)
        $firstNameHasMultipleWords = !blank($fields[$firstNameField])
            && count(preg_split('/\s+/', trim($fields[$firstNameField]))) > 1;

        // Consolidate name parts by combining prefixes with following words
        $consolidatedParts = $this->consolidateNameParts($nameParts);
        $consolidatedCount = count($consolidatedParts);

        // Check if first part is an initial (1-2 chars after removing punctuation)
        $firstPartNormalized = preg_replace('/[^\p{L}\p{N}]/u', '', $consolidatedParts[0]);
        $isFirstPartShort = mb_strlen($firstPartNormalized) <= 2;

        // Determine name indices based on whether first part is short
        if ($isFirstPartShort && $consolidatedCount > 1) {
            $firstNameIndex = [0, 1]; // Combine first two parts
            $fatherNameIndex = 2;
            $grandfatherNameIndex = 3;
            $lastNameIndex = 4;
        } else {
            $firstNameIndex = 0;
            $fatherNameIndex = 1;
            $grandfatherNameIndex = 2;
            $lastNameIndex = 3;
        }

        // Set first_name if blank or has multiple words
        if ((blank($fields[$firstNameField]) || $firstNameHasMultipleWords) && $consolidatedCount > 0) {
            $fields[$firstNameField] = is_array($firstNameIndex)
                ? $consolidatedParts[$firstNameIndex[0]] . ' ' . $consolidatedParts[$firstNameIndex[1]]
                : $consolidatedParts[$firstNameIndex];
        }

        // Set last_name if blank or first_name had multiple words
        if ((blank($fields[$lastNameField]) || $firstNameHasMultipleWords) && $consolidatedCount > 1) {
            if ($consolidatedCount > $lastNameIndex) {
                // If there are remaining parts after standard positions, combine them as last name
                $lastNameParts = array_slice($consolidatedParts, $lastNameIndex);
                $fields[$lastNameField] = implode(' ', $lastNameParts);
            } else {
                // Otherwise, last name is just the last part
                $fields[$lastNameField] = $consolidatedParts[$consolidatedCount - 1];
            }
        }

        // Set father_name only if missing
        if (blank($fields[$fatherNameField]) && $consolidatedCount > $fatherNameIndex) {
            $fields[$fatherNameField] = $consolidatedParts[$fatherNameIndex];
        }

        // Set grandfather_name only if missing
        if (blank($fields[$grandfatherNameField]) && $consolidatedCount > $grandfatherNameIndex) {
            $fields[$grandfatherNameField] = $consolidatedParts[$grandfatherNameIndex];
        }
    }

    /**
     * Consolidate name parts by combining Arabic prefixes with following words
     */
    private function consolidateNameParts(array $nameParts): array
    {
        $prefixes = ['al', 'el', 'abu', 'abo', 'ibn', 'bin', 'bint', 'abd', 'abdul', 'abed', 'abdel'];
        $consolidated = [];
        $i = 0;

        while ($i < count($nameParts)) {
            $currentPart = $nameParts[$i];
            $normalizedCurrent = mb_strtolower(preg_replace('/[^\p{L}\p{N}]/u', '', $currentPart));

            // Check if current part is a prefix and there's a next part
            if (in_array($normalizedCurrent, $prefixes) && isset($nameParts[$i + 1])) {
                // Combine current prefix with next part
                $consolidated[] = $currentPart . ' ' . $nameParts[$i + 1];
                $i += 2; // Skip the next part since we combined it
            } else {
                $consolidated[] = $currentPart;
                $i++;
            }
        }

        return $consolidated;
    }
}
