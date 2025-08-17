<?php

namespace App\Domains\User\Handlers\Query;

use App\Domains\User\Models\User;
use App\Domains\User\Queries\GetAllUsersQuery;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;

class GetAllUsersQueryHandler
{
    protected UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetAllUsersQuery $query)
    {
        return $this->repository->all();
    }
}
