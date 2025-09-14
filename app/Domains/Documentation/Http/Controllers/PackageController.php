<?php

namespace App\Domains\Documentation\Http\Controllers;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\Documentation\Commands\CreatePackageCommand;
use App\Domains\Documentation\Commands\DeletePackageCommand;
use App\Domains\Documentation\Commands\UpdatePackageCommand;
use App\Domains\Documentation\Handlers\Query\GetAllPackageQueryHandler;
use App\Domains\Documentation\Http\Requests\CreatePackageRequest;
use App\Domains\Documentation\Http\Requests\UpdatePackageRequest;
use App\Domains\Documentation\Queries\GetAllPackageQuery;
use App\Domains\Documentation\Queries\GetPackageByIdQuery;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PackageController extends Controller
{

    protected CommandBus $commandBus;
    protected QueryBus $queryBus;
    public function __construct(CommandBus $commandBus , QueryBus $queryBus)
    {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packages = $this->queryBus->dispatch(new GetAllPackageQuery());
        return view('packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('packages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreatePackageRequest $request)
    {
        $this->commandBus->dispatch(new CreatePackageCommand($request->validated()));
        return redirect(route('packages.index'))->with('success', 'Package created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $package = $this->queryBus->dispatch(new GetPackageByIdQuery($id));
        return view('packages.show' , compact('package'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $package = $this->queryBus->dispatch(new GetPackageByIdQuery($id));
        return view('packages.edit', compact('package'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePackageRequest $request, string $id)
    {
        $this->commandBus->dispatch(new UpdatePackageCommand($request->validated(), $id));
        return redirect(route('packages.index'))->with('success', 'Package updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->commandBus->dispatch(new DeletePackageCommand($id));
        return redirect(route('packages.index'))->with('success', 'Package deleted successfully');
    }
}
