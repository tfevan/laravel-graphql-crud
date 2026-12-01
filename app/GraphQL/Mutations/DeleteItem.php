<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Actions\Items\DeleteItem as DeleteItemAction;
use App\Models\User;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final readonly class DeleteItem
{
    public function __construct(private DeleteItemAction $deleteItem)
    {
    }

    /**
     * Resolve the deleteItem mutation.
     */
    public function __invoke(mixed $root, array $args, GraphQLContext $context): bool
    {
        $user = $context->user();
        assert($user instanceof User);

        $this->deleteItem->execute($user, (string) $args['id']);

        return true;
    }
}
