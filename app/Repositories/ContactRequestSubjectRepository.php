<?php

namespace App\Repositories;

use App\Models\ContactRequestSubject;
use App\Repositories\Interfaces\ContactRequestSubjectRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class ContactRequestSubjectRepository extends BaseRepository implements ContactRequestSubjectRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = ContactRequestSubject::class;

    public function getAllPluckSubjectAndId(): array
    {
        return $this->putToCache(
            key: 'contact_request_subjects',
            callback: fn () => $this->query()->pluck('subject', 'id')->toArray(),
        );
    }

    public function getPerTypePluckSubjectAndId($type): array
    {
        return $this->putToCache(
            key: 'contact_request_subjects',
            callback: fn () => $this->query()->whereJsonContains('types', $type)->pluck('subject', 'id')->toArray(),
        );
    }
}
