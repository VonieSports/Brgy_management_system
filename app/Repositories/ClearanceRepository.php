<?php

namespace App\Repositories;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model
use App\Repositories\Contracts\ClearanceRepositoryInterface;

class ClearanceRepository extends BaseRepository implements ClearanceRepositoryInterface
{
    /**
     * Return the fully-qualified model class name.
     */
    public function model(): string
    {
        //return YourModel::class;
    }
}
