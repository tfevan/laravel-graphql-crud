<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Exceptions\InvalidCredentialsException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final readonly class LoginUser
{
    /**
     * Create the action with its dependencies.
     */
    public function __construct(private Request $request)
    {
    }

    /**
     * Authenticate the user and start a fresh session.
     */
    public function execute(string $email, string $password): User
    {
        if (! Auth::guard('web')->attempt(['email' => $email, 'password' => $password])) {
            throw new InvalidCredentialsException();
        }

        $this->request->session()->regenerate();

        $user = Auth::guard('web')->user();
        assert($user instanceof User);

        return $user;
    }
}
