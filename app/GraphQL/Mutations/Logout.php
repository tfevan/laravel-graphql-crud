<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Actions\Auth\LogoutUser;

final readonly class Logout
{
    /**
     * Create the resolver with its dependencies.
     */
    public function __construct(private LogoutUser $logoutUser)
    {
    }

    /**
     * Resolve the logout mutation.
     */
    public function __invoke(): bool
    {
        $this->logoutUser->execute();

        return true;
    }
}
