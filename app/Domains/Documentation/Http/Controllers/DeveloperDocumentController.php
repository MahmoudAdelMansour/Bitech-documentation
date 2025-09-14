<?php

namespace App\Domains\Documentation\Http\Controllers;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\Documentation\Queries\GetAllDocumentationQuery;
use App\Domains\Documentation\Queries\GetDocumentOnActiveQuery;
use App\Http\Controllers\Controller;

class DeveloperDocumentController extends Controller
{
    protected CommandBus $commandBus;
    protected QueryBus $queryBus;
    public function __construct(CommandBus $commandBus , QueryBus $queryBus)
    {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
    }

    public function index()
    {
        $documents = $this->queryBus->dispatch(new GetDocumentOnActiveQuery());
        return view('developer.dashboard', compact('documents'));
    }
}
