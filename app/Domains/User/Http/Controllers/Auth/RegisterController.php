<?php

namespace App\Domains\User\Http\Controllers\Auth;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\User\Commands\UserCommand\CreateDeveloperCommand;
use App\Domains\User\Http\Requests\CreateDeveloperRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    protected CommandBus $commandBus;
    protected QueryBus $queryBus;

    public function __construct(CommandBus $commandBus, QueryBus $queryBus)
    {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
    }

    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration.
     */
    public function postRegister(CreateDeveloperRequest $request)
    {
        $user = $this->commandBus->dispatch(new CreateDeveloperCommand($request->validated()));
        Auth::login($user);
        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')
            ->with('message', 'Account created! Please verify your email.');
    }
}
