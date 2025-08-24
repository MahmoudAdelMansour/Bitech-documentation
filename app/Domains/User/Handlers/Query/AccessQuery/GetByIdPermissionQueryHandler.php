<?php

namespace App\Domains\User\Handlers\Query\AccessQuery;

use App\Domains\User\Queries\AccessQuery\GetByIdPermissionQuery;
use App\Domains\User\Repositories\PermissionRepository;
use Spatie\Permission\Models\Permission;

class GetByIdPermissionQueryHandler
{
    protected PermissionRepository $repository;
    public function __construct(PermissionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetByIdPermissionQuery $query)
    {
        return Permission::findById($query->id);
    }
}
