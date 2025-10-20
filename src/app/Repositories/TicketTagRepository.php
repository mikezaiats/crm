<?php

namespace App\Repositories;

use App\Models\TicketTag;
use App\Repositories\Interfaces\TicketTagRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class TicketTagRepository extends BaseRepository implements TicketTagRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = TicketTag::class;
}
