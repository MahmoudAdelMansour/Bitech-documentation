<?php

namespace App\Domains\User\Handlers\Command\UserCommand;

use App\Domains\User\Commands\UserCommand\DeleteUserCommand;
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
