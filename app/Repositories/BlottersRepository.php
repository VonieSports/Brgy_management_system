<?php

namespace App\Repositories;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model
use App\Repositories\Contracts\BlottersRepositoryInterface;

class BlottersRepository extends BaseRepository implements BlottersRepositoryInterface
{
    /**
     * Return the fully-qualified model class name.
     */
    public function model(): string
    {
        //return YourModel::class;
    }
}
