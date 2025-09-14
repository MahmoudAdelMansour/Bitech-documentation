<?php

namespace App\Domains\User\Handlers\Command\UserCommand;

use App\Domains\User\Commands\UserCommand\CreateDeveloperCommand;
use App\Domains\User\Commands\UserCommand\CreateUserCommand;
use App\Domains\User\Repositories\Contracts\DeveloperRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class CreateDeveloperCommandHandler
{
    protected DeveloperRepositoryInterface $repository;

    public function __construct(DeveloperRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(CreateDeveloperCommand $command)
    {
        return $this->repository->create([
            'name'     => $command->name,
            'email'    => $command->email,
            'password' => Hash::make($command->password),
            'package_id' => $command->package_id,
        ]);
    }
}
