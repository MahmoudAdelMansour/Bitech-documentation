<?php

namespace App\Domains\User\Handlers\Query\AccessQuery;

use App\Domains\User\Queries\AccessQuery\GetAllRolesQuery;
use App\Domains\User\Repositories\Contracts\RoleRepositoryInterface;

class GetAllRolesQueryHandler
{
    protected RoleRepositoryInterface $roleRepository;

    public function __construct(RoleRepositoryInterface $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }
    public function handle(GetAllRolesQuery $query)
    {
        return $this->roleRepository->all();
    }
}
