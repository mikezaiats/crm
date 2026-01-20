<?php

namespace App\Traits;

use App\Models\TemporaryUserDocument;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Livewire\TemporaryUploadedFile;
use Livewire\WithFileUploads;

trait WithCustomFileUploads
{
    use WithFileUploads;

    public bool $isDocumentsDirty = false;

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

    public function getAllFilesInputs(): array
    {
        return collect($this->all())->whereInstanceOf(TemporaryUploadedFile::class)->keys()->toArray();
    }

    public function prepareUserDocument(
        $id,
        $documentable,
        $file,
        $type,
        $path,
        $modelName,
        $forgingKey,
        $defaultName = null,
        $isIdWiseEnabled = false,
        $returnOnlyPath = true
    ) {
        $directory = $isIdWiseEnabled ? 'storage/temp-user-documents' : "storage/{$path}";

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

            $this->isDocumentsDirty = true;

            return [
                'name' => $name,
                'type' => $type,
                'path' => $storedPath,
            ];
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
                'name' => $name,
                'type' => $type,
                'path' => $storedPath,
            ];
        }
    }
}
