<?php

namespace App\Domains\User\Handlers\Command\AccessControl;

use App\Domains\User\Commands\AccessControl\CreatePermissionCommand;
use App\Domains\User\Repositories\Contracts\PermissionRepositoryInterface;

class CreatePermissionCommandHandler
{
    protected PermissionRepositoryInterface $repository;
    public function __construct(PermissionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(CreatePermissionCommand $command)
    {
        return $this->repository->create([
            'name' => $command->name,
            'guard_name' => $command->guard_name,
        ]);
    }
}
