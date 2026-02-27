<?php
// Test the Pass 3 regex on a single file
$file = 'resources/views/templates/crm/forms/documents-corporate-jsc.blade.php';
$content = file_get_contents($file);

// Pass 1
$content = preg_replace(
    '~\s+x-data="\{\s*state:\s*0\s*\}"[\s\S]*?x-on:livewire-upload-error="state=3"(?:\s+x-on:reset-upload\.window="state\s*=\s*0")?~',
    '',
    $content
);

// Pass 2
$content = preg_replace(
    '~(<input[^>]*type="file"[^>]*)wire:model\.blur="([^"]+)"~',
    '$1wire:model="$2"',
    $content
);

// Pass 3
$count = 0;
$new = preg_replace_callback(
    '~
        (<input[\s\S]*?wire:model="([^"]+)"[\s\S]*?>)
        (\s*)
        (<label\b[^>]*>)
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
        (</label>)
    ~x',
    function ($m) use (&$count) {
        $count++;
        $prop = $m[2];
        echo "Match $count: prop='$prop'\n";
        echo "  State block starts: " . substr(trim($m[5]), 0, 50) . "...\n";
        return $m[0]; // don't actually replace, just test matching
    },
    $content
);

echo "\nTotal matches: $count\n";
echo "x-show state==2 still present: " . (strpos($new, 'x-show="state==2"') !== false ? 'YES' : 'NO') . "\n";
echo "x-data still present: " . (strpos($new, 'x-data') !== false ? 'YES' : 'NO') . "\n";
