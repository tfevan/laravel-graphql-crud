<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Auth\SessionGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final readonly class RegisterUser
{
    /**
     * Create the action with its dependencies.
     */
    public function __construct(private Request $request)
    {
    }

    /**
     * Register a new user and sign them in.
     */
    public function execute(string $name, string $email, string $password): User
    {
        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        /** @var SessionGuard $guard */
        $guard = Auth::guard('web');

        $guard->login($user);

        $this->request->session()->regenerate();

        return $user;
    }
}
