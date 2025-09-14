<?php

namespace App\Domains\User\Repositories;

use App\Domains\Shared\Repositories\Contracts\BaseRepository;
use App\Domains\User\Models\Developer;
use App\Domains\User\Repositories\Contracts\DeveloperRepositoryInterface;

class DeveloperRepository extends BaseRepository implements DeveloperRepositoryInterface
{
    public function __construct(Developer $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }
}
