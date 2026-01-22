<?php

namespace App\Repositories\Interfaces;

interface MailTemplateRepositoryInterface
{
    public function all();

    public function find($id);

    public function allForUser($id);

    public function findForUser($id, $userId);

    public function filterForUser($data, $userId);

    public function create($data);

    public function update($template, $data);

    public function delete($template);
}
