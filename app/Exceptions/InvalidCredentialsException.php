<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use GraphQL\Error\ClientAware;

final class InvalidCredentialsException extends Exception implements ClientAware
{
    /**
     * Create the exception with a client-safe message.
     */
    public function __construct()
    {
        parent::__construct('These credentials do not match our records.');
    }

    /**
     * Determine whether the message may be shown to the client.
     */
    public function isClientSafe(): bool
    {
        return true;
    }
}
