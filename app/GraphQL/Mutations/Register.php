<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Actions\Auth\RegisterUser;
use App\Models\User;

final readonly class Register
{
    /**
     * Create the resolver with its dependencies.
     */
    public function __construct(private RegisterUser $registerUser)
    {
    }

    /**
     * Resolve the register mutation.
     */
    public function __invoke(mixed $root, array $args): User
    {
        return $this->registerUser->execute($args['name'], $args['email'], $args['password']);
    }
}
