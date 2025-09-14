<?php

namespace App\Domains\User\Handlers\Command\UserCommand;

use App\Domains\User\Commands\UserCommand\UpdateDeveloperCommand;
use App\Domains\User\Repositories\Contracts\DeveloperRepositoryInterface;

class UpdateDeveloperCommandHandler
{
    protected DeveloperRepositoryInterface $repository;

    public function __construct(DeveloperRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(UpdateDeveloperCommand $command)
    {
        return $this->repository->update($command->id , $command->data);
    }

}
