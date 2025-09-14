<?php

namespace App\Domains\User\Http\Controllers;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\Documentation\Queries\GetAllPackageQuery;
use App\Domains\User\Commands\UserCommand\CreateDeveloperCommand;
use App\Domains\User\Commands\UserCommand\DeleteDeveloperCommand;
use App\Domains\User\Commands\UserCommand\UpdateDeveloperCommand;
use App\Domains\User\Http\Requests\CreateDeveloperRequest;
use App\Domains\User\Http\Requests\UpdateDeveloperRequest;
use App\Domains\User\Models\Developer;
use App\Domains\User\Queries\UserQuery\GetAllDeveloperQuery;
use App\Domains\User\Queries\UserQuery\GetDeveloperByIdQuery;
use App\Http\Controllers\Controller;

class DeveloperController extends Controller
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
        $developers = $this->queryBus->dispatch(new GetAllDeveloperQuery());
        $developers = Developer::with('package')->get();
        return view('developer-crud.index', compact('developers'));
    }

    public function create()
    {
        $packages = $this->queryBus->dispatch(new GetAllPackageQuery());
        return view('developer-crud.create', compact('packages'));
    }

    public function store(CreateDeveloperRequest $request)
    {
        $this->commandBus->dispatch(new CreateDeveloperCommand($request->validated()));
        return redirect()->route('developers.index')->with('success', 'developer created successfully.');
    }

    public function show(int $id)
    {
        $developer = $this->queryBus->dispatch(new GetDeveloperByIdQuery($id));
        return view('developer-crud.show', compact('developer'));
    }

    public function edit(int $id)
    {
        $developer = $this->queryBus->dispatch(new GetDeveloperByIdQuery($id));
        $packages = $this->queryBus->dispatch(new GetAllPackageQuery());
        return view('developer-crud.edit', compact('developer' ,'packages'));
    }

    public function update(UpdateDeveloperRequest $request, int $id)
    {
        $this->commandBus->dispatch(new UpdateDeveloperCommand($id, $request->validated()));
        return redirect()->route('developers.index')->with('success', 'developer updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->commandBus->dispatch(new DeleteDeveloperCommand($id));
        return redirect()->route('developers.index')->with('success', 'developer deleted successfully.');
    }

}
