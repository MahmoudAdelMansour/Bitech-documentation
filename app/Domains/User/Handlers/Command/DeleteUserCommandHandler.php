<?php

namespace App\Domains\User\Handlers\Command;

use App\Domains\User\Commands\DeleteUserCommand;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;

class DeleteUserCommandHandler
{
    protected UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(DeleteUserCommand $command)
    {
        return $this->repository->delete($command->id);
    }
}
