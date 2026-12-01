<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use GraphQL\Error\ClientAware;

final class ItemNotFoundException extends Exception implements ClientAware
{
    /**
     * Create the exception with a client-safe message.
     */
    public function __construct()
    {
        parent::__construct('Item not found.');
    }

    /**
     * Determine whether the message may be shown to the client.
     */
    public function isClientSafe(): bool
    {
        return true;
    }
}
