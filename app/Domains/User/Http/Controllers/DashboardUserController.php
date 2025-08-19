<?php

namespace App\Domains\User\Http\Controllers;

use App\Http\Controllers\Controller;

class DashboardUserController extends Controller
{
    public function dashboard()
    {
        return view('dashboard.index');
    }
}
