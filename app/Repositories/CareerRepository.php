<?php

namespace App\Repositories;

use App\Models\Career;
use App\Repositories\Interfaces\CareerRepositoryInterface;

class CareerRepository implements CareerRepositoryInterface
{
    public function all()
    {
        return Career::latest();
    }

    public function find($careerId)
    {
        return Career::findOrFail($careerId);
    }

    public function createCareer(object $data)
    {
        $this->saveCareer(new Career(), $data);
    }

    public function updateCareer($career, object $data)
    {
        $this->saveCareer($career, $data);
    }

    public function deleteCareer($career)
    {
        $career->delete();
    }

    protected function initializeCareerDataToSaving(object &$data)
    {
        $data->websites = json_encode($data->websites);
        if (isset($data->all_countries)) {
            $data->countries = json_encode(['all']);
        } else {
            $data->countries = json_encode($data->countries);
        }
    }

    protected function saveCareer($career, object $data)
    {
        $this->initializeCareerDataToSaving($data);

        if ($data->title && $data->title != $career->title) {
            $career->title = $data->title;
        }

        if ($data->location && $data->location != $career->location) {
            $career->location = $data->location;
        }

        if ($data->department_id && $data->department_id !== $career->department_id) {
            $career->department_id = $data->department_id;
        }

        if ($data->status && $data->status !== $career->status) {
            $career->status = $data->status;
        }

        if ($data->url && $data->url !== $career->url) {
            $career->url = $data->url;
        }

        if ($data->websites && $data->websites !== $career->website_ids) {
            $career->website_ids = $data->websites;
        }

        if ($data->countries && $data->countries !== $career->countries_ids) {
            $career->countries_ids = $data->countries;
        }

        $career->save();
    }
}
