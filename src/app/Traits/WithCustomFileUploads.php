<?php

namespace App\Traits;

use Livewire\WithFileUploads;
use Livewire\TemporaryUploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

trait WithCustomFileUploads
{
    use WithFileUploads;

    public function storeFile($file, string $toPath): string
    {
        $hashName = $file->hashName();

        $filePath = $file->getRealPath();

        $content = File::get($filePath);

        Storage::put("$toPath/$hashName", $content);

        return $hashName;
    }

    public function clearTemp(): void
    {
        $documents = collect($this->all())->whereInstanceOf(TemporaryUploadedFile::class)->toArray();

        foreach ($documents as $document) {
            $document->delete();
        }
    }
}
