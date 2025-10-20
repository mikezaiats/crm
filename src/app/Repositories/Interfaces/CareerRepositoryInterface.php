<?php

namespace App\Repositories\Interfaces;

interface CareerRepositoryInterface
{
    public function all();

    public function find($careerId);

    public function createCareer(object $data);

    public function updateCareer($career, object $data);

    public function deleteCareer($career);
}
