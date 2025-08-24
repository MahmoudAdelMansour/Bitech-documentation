<?php

namespace App\Domains\User\Http\Controllers;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\User\Commands\UserCommand\CreateUserCommand;
use App\Domains\User\Commands\UserCommand\DeleteUserCommand;
use App\Domains\User\Commands\UserCommand\UpdateUserCommand;
use App\Domains\User\Http\Requests\CreateUserRequest;
use App\Domains\User\Http\Requests\UpdateUserRequest;
use App\Domains\User\Queries\UserQuery\GetAllUsersQuery;
use App\Domains\User\Queries\UserQuery\GetUserByIdQuery;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    protected CommandBus $commandBus;
    protected QueryBus $queryBus;

    public function __construct(CommandBus $commandBus, QueryBus $queryBus)
    {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
    }

    public function index()
    {
        $users = $this->queryBus->dispatch(new GetAllUsersQuery());
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(CreateUserRequest $request)
    {
        $this->commandBus->dispatch(new CreateUserCommand($request->validated()));
        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show(int $id)
    {
        $user = $this->queryBus->dispatch(new GetUserByIdQuery($id));
        return view('users.show', compact('user'));
    }

    public function edit(int $id)
    {
        $user = $this->queryBus->dispatch(new GetUserByIdQuery($id));
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, int $id)
    {
        $this->commandBus->dispatch(new UpdateUserCommand($id, $request->validated()));
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->commandBus->dispatch(new DeleteUserCommand($id));
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
