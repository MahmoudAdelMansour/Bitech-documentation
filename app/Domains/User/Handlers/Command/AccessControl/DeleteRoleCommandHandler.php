<?php

namespace App\Domains\User\Handlers\Command\AccessControl;

use App\Domains\User\Commands\UserCommand\DeleteUserCommand;
use App\Domains\User\Repositories\Contracts\RoleRepositoryInterface;

class DeleteRoleCommandHandler
{
    protected RoleRepositoryInterface $roleRepository;

    public function __construct(RoleRepositoryInterface $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }
    public function handle(DeleteUserCommand $command)
    {
        return $this->roleRepository->delete($command->id);
    }
}
