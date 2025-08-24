<?php

namespace App\Domains\User\Http\Controllers;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\User\Commands\AccessControl\CreateRoleCommand;
use App\Domains\User\Commands\AccessControl\DeleteRoleCommand;
use App\Domains\User\Commands\AccessControl\UpdateRoleCommand;
use App\Domains\User\Http\Requests\CreateRoleRequest;
use App\Domains\User\Http\Requests\UpdateRoleRequest;
use App\Domains\User\Queries\AccessQuery\GetAllRolesQuery;
use App\Domains\User\Queries\AccessQuery\GetRoleByIdQuery;
use App\Http\Controllers\Controller;

class RoleController extends Controller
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
        $role = $this->queryBus->dispatch(new GetAllRolesQuery());
        return view('role.index', compact('role'));
    }

    public function create()
    {
        return view('role.create');
    }

    public function store(CreateRoleRequest $request)
    {
        $this->commandBus->dispatch(new CreateRoleCommand($request->validated()));
        return redirect()->route('roles.index')->with('success', 'Role created Successfully.');
    }

    public function edit(int $id)
    {

        $role = $this->queryBus->dispatch(new GetRoleByIdQuery($id));
        return view('role.edit', compact('role'));
    }

    public function update(UpdateRoleRequest $request, int $id)
    {
        $this->commandBus->dispatch(new UpdateRoleCommand($id, $request->validated()));
        return redirect()->route('roles.index')->with('success', 'Role updated Successfully.');
    }

    public function destroy(int $id)
    {
        $this->commandBus->dispatch(new DeleteRoleCommand($id));
        return redirect()->route('roles.index')->with('success', 'Role deleted Successfully.');
    }
}
