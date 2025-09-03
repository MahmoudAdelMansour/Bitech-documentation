<?php

namespace App\Domains\User\Handlers\Command\UserCommand;

use App\Domains\User\Commands\UserCommand\UpdateUserCommand;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;

class UpdateUserCommandHandler
{
    protected UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(UpdateUserCommand $command)
    {
        return $this->repository->update($command->id, $command->data);
    }
}
