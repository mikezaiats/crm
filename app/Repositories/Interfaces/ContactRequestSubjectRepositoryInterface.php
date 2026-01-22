<?php

namespace App\Repositories\Interfaces;

/**
 * @mixin BaseRepositoryInterface
 */
interface ContactRequestSubjectRepositoryInterface
{
    /**
     * @return array
     */
    public function getAllPluckSubjectAndId(): array;

    public function getPerTypePluckSubjectAndId($type): array;
}
