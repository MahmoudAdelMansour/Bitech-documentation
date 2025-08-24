<?php

namespace App\Domains\User\Handlers\Command\AccessControl;

use App\Domains\User\Commands\AccessControl\UpdateRoleCommand;
use App\Domains\User\Repositories\Contracts\RoleRepositoryInterface;

class UpdateRoleCommandHandler
{
    protected RoleRepositoryInterface $roleRepository;
    public function __construct(RoleRepositoryInterface $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }
    public function handle(UpdateRoleCommand $command)
    {
        return $this->roleRepository->update($command->id, $command->data);
    }
}
