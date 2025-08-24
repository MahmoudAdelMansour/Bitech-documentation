<?php

namespace App\Domains\User\Http\Controllers;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\User\Commands\AccessControl\CreatePermissionCommand;
use App\Domains\User\Commands\AccessControl\DeletePermissionCommand;
use App\Domains\User\Commands\AccessControl\UpdatePermissionCommand;
use App\Domains\User\Http\Requests\CreatePermissionRequest;
use App\Domains\User\Http\Requests\UpdatePermissionRequest;
use App\Domains\User\Queries\AccessQuery\GetAllPermissionQuery;
use App\Domains\User\Queries\AccessQuery\GetByIdPermissionQuery;
use App\Http\Controllers\Controller;


class PermissionController extends Controller
{
    protected CommandBus $CommandBus;
    protected QueryBus $QueryBus;

    public function __construct(CommandBus $CommandBus, QueryBus $QueryBus)
    {
        $this->CommandBus = $CommandBus;
        $this->QueryBus = $QueryBus;
    }

    public function index()
    {
        $permission = $this->QueryBus->dispatch(new GetAllPermissionQuery());
        return view('permission.index', compact('permission'));
    }

    public function create()
    {
        return view('permission.create');
    }

    public function store(CreatePermissionRequest $request)
    {
        $permission = $this->CommandBus->dispatch(new CreatePermissionCommand($request->validated()));
        return redirect()->route('permissions.index')->with('success', 'Permission created successfully');
    }

    public function edit(int $id)
    {
        $permission = $this->QueryBus->dispatch(new GetByIdPermissionQuery($id));
        return view('permission.edit', compact('permission'));
    }

    public function update(int $id, UpdatePermissionRequest $request)
    {
        $permission = $this->QueryBus->dispatch(new UpdatePermissionCommand($id, $request->validated()));
        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully');
    }

    public function destroy(int $id)
    {
        $this->CommandBus->dispatch(new DeletePermissionCommand($id));
        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully');
    }
}
