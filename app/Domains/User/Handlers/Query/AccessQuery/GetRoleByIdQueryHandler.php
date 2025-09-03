<?php

namespace App\Domains\User\Handlers\Query\AccessQuery;

use App\Domains\User\Queries\AccessQuery\GetRoleByIdQuery;
use App\Domains\User\Repositories\Contracts\RoleRepositoryInterface;
use Spatie\Permission\Models\Role;

class GetRoleByIdQueryHandler
{
    protected RoleRepositoryInterface $roleRepository;
    public function __construct(RoleRepositoryInterface $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    public function handle(GetRoleByIdQuery $query)
    {
        return Role::findById($query->id);
    }
}
