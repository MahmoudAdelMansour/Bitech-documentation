<?php

namespace App\Domains\User\Handlers\Command\AccessControl;

use App\Domains\User\Commands\AccessControl\DeletePermissionCommand;
use App\Domains\User\Repositories\PermissionRepository;

class DeletePermissionCommandHandler
{
    protected PermissionRepository $permissionRepository;
    public function __construct(PermissionRepository $permissionRepository)
    {
        $this->permissionRepository = $permissionRepository;
    }

    public function handle(DeletePermissionCommand $command)
    {
        return $this->permissionRepository->delete($command->id);
    }
}
