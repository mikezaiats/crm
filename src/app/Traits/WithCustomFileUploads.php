<?php

namespace App\Traits;

use App\Models\TemporaryUserDocument;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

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

    public function prepareUserDocument($id, $documentable, $file, $type, $path, $defaultName, $modelName, $forgingKey, $isIdWiseEnabled = false, $returnOnlyPath = true)
    {
        $directory = $isIdWiseEnabled
            ? "storage/temp-user-documents/{$id}"
            : "storage/{$path}";

        $storedPath = $this->storeFile($file, $directory);
        $name = $file->getClientOriginalName() ?? $defaultName ?? 'document';

        if ($isIdWiseEnabled) {
            TemporaryUserDocument::query()->updateOrCreate(
                [
                    'documentable_id' => $id,
                    'documentable_type' => get_class($documentable),
                    'type' => $type,
                ],
                [
                    'path' => $storedPath,
                    'name' => $name,
                ]
            );

            return $storedPath;
        } else {
            $modelName::query()->updateOrCreate([
                $forgingKey => $id,
                'type' => $type,
            ], [
                'path' => $storedPath,
            ]);

            if ($returnOnlyPath) {
                return $storedPath;
            }

            return [
                'type' => $type,
                'path' => $storedPath,
            ];
        }
    }
}
