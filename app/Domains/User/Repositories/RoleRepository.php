<?php

namespace App\Domains\User\Repositories;

use App\Domains\Shared\Repositories\Contracts\BaseRepository;
use App\Domains\User\Repositories\Contracts\RoleRepositoryInterface;
use Spatie\Permission\Models\Role;

class RoleRepository extends BaseRepository implements  RoleRepositoryInterface
{

    public function __construct(Role $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }
}
