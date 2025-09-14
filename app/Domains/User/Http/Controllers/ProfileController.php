<?php

namespace App\Domains\User\Http\Controllers;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\Documentation\Models\Subscribe;
use App\Domains\Documentation\Queries\GetDocumentOnActiveQuery;
use App\Domains\User\Models\Developer;
use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function profile()
    {
        $user = Auth('developer')->user()->id;
        $profile = Developer::with(['package' , 'subscription'])->find($user);
//        dd($profile);
        return view('developer.profile', compact('profile'));
    }
}
