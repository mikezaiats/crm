<?php

namespace App\Repositories;

use App\Models\MailTemplate;
use App\Repositories\Interfaces\MailTemplateRepositoryInterface;

class MailTemplateRepository implements MailTemplateRepositoryInterface
{
    public function all()
    {
        return MailTemplate::with('user')->latest('id');
    }

    public function allForUser($userId)
    {
        return MailTemplate::with('user')->basedUserId($userId)->latest('id');
    }

    public function findForUser($id, $userId)
    {
        return MailTemplate::with('user')->basedUserId($userId)->basedId($id);
    }

    public function filterForUser($data, $userId)
    {
        $query = MailTemplate::with('user')->basedUserId($userId);
        if (isset($data['title'])) {
            $query->searchBy('title', $data['title']);
        }

        return $query;
    }

    public function find($id)
    {
        return MailTemplate::with('user')->basedId($id);
    }

    public function create($data)
    {
        $template = new MailTemplate();
        $template->user_id = $data['user_id'];
        $this->save($template, (object) $data);
    }

    public function update($template, $data)
    {
        $this->save($template, (object) $data);
    }

    public function delete($template)
    {
        $template->delete();
    }

    protected function save($template, $data)
    {
        $template->title = $data->title;
        $template->text = $data->text;
        $template->save();
    }
}
