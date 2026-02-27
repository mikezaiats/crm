<?php
/**
 * Replaces Alpine.js upload state machines with wire:loading directives.
 *
 * Before:
 *   <div class="custom-file" x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
 *       x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3">
 *     <input type="file" wire:model.blur="PROP" ...>
 *     <label ...>
 *       <div x-show="state==2">...document_uploaded...</div>
 *       <div x-show="state==3">...failed_to_upload...</div>
 *       <div x-show="state == 0" wire:ignore class="choose_file">...</div>
 *       <div x-show="state==1" ... class="spinner-border ..."></div>
 *     </label>
 *   </div>
 *
 * After:
 *   <div class="custom-file">
 *     <input type="file" wire:model="PROP" ...>
 *     <label ...>
 *       @if (CONDITION)
 *           <div>..document_uploaded..</div>
 *       @else
 *           <div wire:loading.remove wire:target="PROP" class="choose_file">...</div>
 *           <div wire:loading wire:target="PROP" ...spinner...></div>
 *       @endif
 *     </label>
 *   </div>
 */

$files = [
    // templates/forms
    'resources/views/templates/crm/forms/documents-corporate-jsc.blade.php',
    'resources/views/templates/crm/forms/company-managers-form.blade.php',
    'resources/views/templates/crm/forms/company-holders-jsc-form.blade.php',
    'resources/views/templates/crm/forms/company-individuals-form.blade.php',
    'resources/views/templates/crm/forms/company-signatories-form.blade.php',
    'resources/views/templates/crm/forms/company-holders-form.blade.php',
    'resources/views/templates/crm/forms/agent-documents-form.blade.php',
    'resources/views/templates/crm/forms/africa-documents-form.blade.php',
    'resources/views/templates/crm/forms/personal-information-form.blade.php',
    'resources/views/templates/crm/forms/seych-documents-form.blade.php',
    'resources/views/templates/crm/forms/seych-documents-residence-indv-form.blade.php',
    'resources/views/templates/crm/forms/documents-residence-indv-form.blade.php',
    'resources/views/templates/crm/forms/proof-of-residence-types.blade.php',
    'resources/views/templates/crm/forms/proof-of-residence-types-corporate.blade.php',
    'resources/views/templates/crm/forms/company-profile-form.blade.php',
    'resources/views/templates/crm/forms/documents-corporate-africa.blade.php',
    // templates/partials
    'resources/views/templates/crm/partials/corporate-documents-form.blade.php',
    'resources/views/templates/crm/partials/id_wise.blade.php',
    'resources/views/templates/crm/partials/cyprus-documents-upload.blade.php',
    // components
    'resources/views/components/kyc-corporate-profile-africa.blade.php',
    'resources/views/components/kyc-profile-asic.blade.php',
    'resources/views/components/kyc-profile-jsc.blade.php',
    'resources/views/components/kyc-profile-cyprus.blade.php',
    'resources/views/components/kyc-corporate-profile-global.blade.php',
    'resources/views/components/register-new-account-form.blade.php',
];

$baseDir = __DIR__;
$totalWidgets = 0;
$totalFiles = 0;

/**
 * Resolve a wire:model property string to:
 *  - Blade @if condition
 *  - wire:target attribute value
 */
function resolveProperty(string $prop): array
{
    // Dynamic Blade expression: "{{ $scope }}.utility_bills"
    if (preg_match('/^\{\{\s*(\$\w+)\s*\}\}\.(.+)$/', $prop, $m)) {
        $scopeExpr = trim($m[1]); // e.g. "$scope"
        $key = trim($m[2]);
        return [
            'ifCondition' => "data_get({$scopeExpr}, '{$key}')",
            'wireTarget'  => $prop,
        ];
    }

    // Dotted notation: "new_manager_documents.id_card_1"
    if (str_contains($prop, '.')) {
        [$arr, $key] = explode('.', $prop, 2);
        return [
            'ifCondition' => "data_get(\${$arr}, '{$key}')",
            'wireTarget'  => $prop,
        ];
    }

    // Simple property
    return [
        'ifCondition' => "\${$prop}",
        'wireTarget'  => $prop,
    ];
}

/**
 * Detect the leading whitespace indent of the label's inner content.
 */
function detectInnerIndent(string $stateDivsBlock): string
{
    if (preg_match('/\n(\s+)<div/', $stateDivsBlock, $m)) {
        return $m[1];
    }
    return '                        ';
}

/**
 * Build the replacement label inner content.
 */
function buildWireLoadingBlock(string $indent, string $ifCondition, string $wireTarget): string
{
    return
        "\n{$indent}@if ({$ifCondition})\n" .
        "{$indent}    <div>\n" .
        "{$indent}        <i class=\"las la-check text-success\"></i>\n" .
        "{$indent}        <span class=\"text-success\">{{ __('content.document_uploaded') }}</span>\n" .
        "{$indent}    </div>\n" .
        "{$indent}@else\n" .
        "{$indent}    <div wire:loading.remove wire:target=\"{$wireTarget}\" class=\"choose_file\">{{ __('content.choose_file') }}</div>\n" .
        "{$indent}    <div wire:loading wire:target=\"{$wireTarget}\" style=\"display: none\"\n" .
        "{$indent}        class=\"spinner-border spinner-border-sm text-info\"></div>\n" .
        "{$indent}@endif\n";
}

/**
 * Process a single file.
 * Returns [newContent, widgetCount].
 */
function processFile(string $content): array
{
    $count = 0;

    // -----------------------------------------------------------------------
    // PASS 1: Remove Alpine attributes from custom-file div opening tags.
    // Matches variants:
    //   x-data="{ state: 0 }" x-on:livewire-upload-start="state=1"
    //   x-on:livewire-upload-finish="state=2" x-on:livewire-upload-error="state=3"
    //   [optional: x-on:reset-upload.window="state = 0"]
    // These may be spread across lines.
    // -----------------------------------------------------------------------
    $content = preg_replace(
        '~\s+x-data="\{\s*state:\s*0\s*\}"[\s\S]*?x-on:livewire-upload-error="state=3"(?:\s+x-on:reset-upload\.window="state\s*=\s*0")?~',
        '',
        $content
    );

    // -----------------------------------------------------------------------
    // PASS 2: Change wire:model.blur="X" to wire:model="X" on file inputs only.
    // -----------------------------------------------------------------------
    $content = preg_replace(
        '~(<input[^>]*type="file"[^>]*)wire:model\.blur="([^"]+)"~',
        '$1wire:model="$2"',
        $content
    );

    // -----------------------------------------------------------------------
    // PASS 3: Replace state divs inside labels.
    //
    // Matches:
    //   <input ... wire:model="PROP" ...>
    //   [whitespace]
    //   <label ...>
    //   [state divs block: 4 divs with x-show="state==N"]
    //   </label>
    //
    // The state divs block always ends with the spinner div closing:
    //   class="spinner-border spinner-border-sm text-info"></div>
    //
    // Strategy: capture the input tag (to get PROP), then the label+stateBlock+/label.
    // -----------------------------------------------------------------------
    $content = preg_replace_callback(
        '~
            # Input tag with wire:model (may span multiple lines)
            (<input[\s\S]*?wire:model="([^"]+)"[\s\S]*?>)
            # Whitespace/newlines between input and label
            (\s*)
            # Label opening tag
            (<label\b[^>]*>)
            # State divs block: everything from the first x-show="state==" div
            # up to and including the spinner div closing tag + optional trailing space
            (
                \s*
                <div[^>]*x-show="state==2"[\s\S]*?</div>
                \s*
                <div[^>]*x-show="state==3"[\s\S]*?</div>
                \s*
                <div[^>]*x-show="state\s*==\s*0"[\s\S]*?</div>
                \s*
                <div[\s\S]*?class="spinner-border\s+spinner-border-sm\s+text-info"></div>
                \s*
            )
            # Closing label tag
            (</label>)
        ~x',
        function ($m) use (&$count) {
            $inputTag     = $m[1];
            $prop         = $m[2];
            $between      = $m[3];
            $labelOpenTag = $m[4];
            $stateDivs    = $m[5]; // old state block (discarded)
            $closingLabel = $m[6];

            $count++;

            ['ifCondition' => $ifCondition, 'wireTarget' => $wireTarget] = resolveProperty($prop);

            $indent = detectInnerIndent($stateDivs);
            $newBlock = buildWireLoadingBlock($indent, $ifCondition, $wireTarget);

            return $inputTag . $between . $labelOpenTag . $newBlock . $closingLabel;
        },
        $content
    );

    return [$content, $count];
}

foreach ($files as $relFile) {
    $filePath = $baseDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relFile);

    if (!file_exists($filePath)) {
        echo "SKIP (not found): $relFile\n";
        continue;
    }

    $original = file_get_contents($filePath);
    [$new, $count] = processFile($original);

    if ($new !== $original) {
        file_put_contents($filePath, $new);
        echo "FIXED ({$count} widgets): $relFile\n";
        $totalWidgets += $count;
        $totalFiles++;
    } else {
        echo "NO CHANGE: $relFile\n";
    }
}

echo "\nDone. Fixed $totalWidgets widgets across $totalFiles files.\n";
