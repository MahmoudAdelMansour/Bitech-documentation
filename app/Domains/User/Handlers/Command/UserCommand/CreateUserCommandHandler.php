<?php

namespace App\Domains\User\Handlers\Command\UserCommand;

use App\Domains\User\Commands\UserCommand\CreateUserCommand;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class CreateUserCommandHandler
{
    protected UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(CreateUserCommand $command)
    {
        return $this->repository->create([
            'name'     => $command->name,
            'email'    => $command->email,
            'password' => Hash::make($command->password),
        ]);
    }
}
