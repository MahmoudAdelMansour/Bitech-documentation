<?php

namespace App\Domains\User\Http\Controllers;

use App\CQRS\QueryBus;
use App\Domains\Documentation\Queries\GetAllDocumentationQuery;
use App\Http\Controllers\Controller;

class DashboardUserController extends Controller
{

    protected QueryBus $queryBus;

    public function __construct(QueryBus $queryBus)
    {
        $this->queryBus = $queryBus;
    }
    public function devDashboard()
    {
        return view('developer.dashboard');
    }

    public function index()
    {
        $documents = $this->queryBus->dispatch(new GetAllDocumentationQuery());
        return view('document', compact('documents'));
    }
}
