<?php

namespace App\Domains\User\Handlers\Command\AccessControl;

use App\Domains\User\Commands\AccessControl\UpdatePermissionCommand;
use App\Domains\User\Repositories\PermissionRepository;

class UpdatePermissionCommandHandler
{
    protected PermissionRepository $repository;
    public function __construct(PermissionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function handle(UpdatePermissionCommand $command)
    {
        return $this->repository->update($command->id ,$command->data);
    }
}
