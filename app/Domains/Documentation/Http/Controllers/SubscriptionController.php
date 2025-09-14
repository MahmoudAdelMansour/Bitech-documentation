<?php

namespace App\Domains\Documentation\Http\Controllers;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\Documentation\Models\Package;
use App\Domains\Documentation\Queries\GetAllPackageQuery;
use App\Http\Controllers\Controller;

class SubscriptionController extends Controller
{
    public CommandBus $commandBus;
    public QueryBus $queryBus;
    public function __construct(CommandBus $commandBus, QueryBus $queryBus)
    {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
    }
    public function ShowPackage(Package $package)
    {
        $packages = $this->queryBus->dispatch(new GetAllPackageQuery());
        return view('developer.subscription', compact('packages'));
    }
}
