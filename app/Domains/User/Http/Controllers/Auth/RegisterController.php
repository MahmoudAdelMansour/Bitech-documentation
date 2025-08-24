<?php

namespace App\Domains\User\Http\Controllers\Auth;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\User\Commands\UserCommand\CreateUserCommand;
use App\Domains\User\Http\Requests\CreateUserRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    protected CommandBus $commandBus;
    protected QueryBus $queryBus;

    public function __construct(CommandBus $commandBus, QueryBus $queryBus)
    {
        $this->commandBus = $commandBus;
        $this->queryBus   = $queryBus;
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
    public function postRegister(CreateUserRequest $request)
    {
        // 1. Create User via CommandBus
        $user = $this->commandBus->dispatch(
            new CreateUserCommand($request->validated())
        );

        // 2. Auto-login the user
        Auth::login($user);

        // 3. Send verification email
        $user->sendEmailVerificationNotification();

        // 4. Redirect to email verification notice
        return redirect()->route('verification.notice')
            ->with('message', 'Account created! Please verify your email.');
    }
}
