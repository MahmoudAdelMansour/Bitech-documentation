<?php

namespace App\Domains\User\Handlers\Command\AccessControl;

use App\Domains\User\Commands\AccessControl\CreateRoleCommand;
use App\Domains\User\Repositories\Contracts\RoleRepositoryInterface;

class CreateRoleCommandHandler
{
    protected RoleRepositoryInterface $roleRepository;
    public function __construct(RoleRepositoryInterface $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }
    public function handle(CreateRoleCommand $command)
    {
        return $this->roleRepository->create([
            'name' => $command->name,
            'guard_name' => $command->guard_name,
        ]);
    }
}

