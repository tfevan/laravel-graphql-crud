<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use Illuminate\Auth\SessionGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final readonly class LogoutUser
{
    /**
     * Create the action with its dependencies.
     */
    public function __construct(private Request $request)
    {
    }

    /**
     * Sign the user out and invalidate the session.
     */
    public function execute(): void
    {
        /** @var SessionGuard $guard */
        $guard = Auth::guard('web');

        $guard->logout();

        $this->request->session()->invalidate();
        $this->request->session()->regenerateToken();
    }
}
