<?php

namespace App\Domains\User\Handlers\Query\AccessQuery;

use App\Domains\User\Queries\AccessQuery\GetAllPermissionQuery;
use App\Domains\User\Repositories\PermissionRepository;

class GetAllPermissionQueryHandler
{
    protected PermissionRepository $permissionRepository;
    public function __construct(PermissionRepository $permissionRepository)
    {
        $this->permissionRepository = $permissionRepository;
    }

    public function handle(GetAllPermissionQuery $command)
    {
        return $this->permissionRepository->all();
    }
}
