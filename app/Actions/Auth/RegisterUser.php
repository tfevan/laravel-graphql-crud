<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final readonly class RegisterUser
{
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

        Auth::guard('web')->login($user);
        $this->request->session()->regenerate();

        return $user;
    }
}
