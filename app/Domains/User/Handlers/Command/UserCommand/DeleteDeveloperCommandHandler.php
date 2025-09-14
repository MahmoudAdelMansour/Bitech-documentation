<?php

namespace App\Domains\User\Handlers\Command\UserCommand;

use App\Domains\User\Commands\UserCommand\DeleteDeveloperCommand;
use App\Domains\User\Repositories\Contracts\DeveloperRepositoryInterface;

class DeleteDeveloperCommandHandler
{
    protected DeveloperRepositoryInterface $repository;

    public function __construct(DeveloperRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(DeleteDeveloperCommand $command)
    {
        return $this->repository->delete($command->id);
    }
}
