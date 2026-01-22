<?php

namespace App\Integrations\IDWise\DTOs;

class DocumentAttachment
{
    public function __construct(
        public readonly string $fieldName,
        public readonly string $data,
        public readonly string $filename,
        public readonly string $mime,
        public readonly string $path
    ) {
    }

    public static function create(
        string $fieldName,
        string $data,
        string $filename,
        string $mime,
        string $path
    ): self {
        return new self(
            fieldName: $fieldName,
            data: $data,
            filename: $filename,
            mime: $mime,
            path: $path
        );
    }

    public static function from(array $data): self
    {
        return new self(
            fieldName: $data['fieldName'],
            data: $data['data'],
            filename: $data['filename'],
            mime: $data['mime'],
            path: $data['path'] ?? ''
        );
    }

    public function toArray(): array
    {
        return [
            'fieldName' => $this->fieldName,
            'data' => $this->data,
            'filename' => $this->filename,
            'mime' => $this->mime,
        ];
    }
}
