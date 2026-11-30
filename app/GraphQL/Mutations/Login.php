<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Actions\Auth\LoginUser;
use App\Models\User;

final readonly class Login
{
    /**
     * Create the resolver with its dependencies.
     */
    public function __construct(private LoginUser $loginUser)
    {
    }

    /**
     * Resolve the login mutation.
     */
    public function __invoke(mixed $root, array $args): User
    {
        return $this->loginUser->execute($args['email'], $args['password']);
    }
}
