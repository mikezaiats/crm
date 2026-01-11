<?php

namespace App\Interfaces;

interface RecipientInterface
{
    public function getRecipient($id);

    public function getContactName($reminder);

    public function getContactUrl($reminder);
}
