<?php

namespace App\Domains\User\Http\Controllers\Auth;

use App\Domains\User\Models\Admin;
use App\Domains\User\Models\Developer;
use App\Domains\User\Models\User;
use App\Domains\User\Services\Auth\AdminAuthService;
use App\Domains\User\Services\Auth\DeveloperAuthService;
use App\Domains\User\Services\Auth\UserAuthService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SwitchingAuthController extends Controller
{
    protected UserAuthService $userAuthService;
    protected AdminAuthService $adminAuthService;
    protected DeveloperAuthService $developerAuthService;

    public function __construct(
        UserAuthService $userAuthService,
        AdminAuthService $adminAuthService,
        DeveloperAuthService $developerAuthService
    ) {
        $this->userAuthService = $userAuthService;
        $this->adminAuthService = $adminAuthService;
        $this->developerAuthService = $developerAuthService;
    }

    public function PostLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (User::where('email', $credentials['email'])->exists()) {
            if ($this->userAuthService->attemptLogin($credentials)) {
                return redirect()->route('admin-dashboard');
            }
        }

        if (Admin::where('email', $credentials['email'])->exists()) {
            if ($this->adminAuthService->attemptLogin($credentials)) {
                return redirect()->route('admin-dashboard');
            }
        }

        if (Developer::where('email', $credentials['email'])->exists()) {
            if ($this->developerAuthService->attemptLogin($credentials)) {
                return redirect()->route('developer-dashboard');
            }
        }

        return back()->with('error', 'Invalid credentials.');
    }

    public function adminDashboard()
    {
        return view('dashboard.index');
    }
}
