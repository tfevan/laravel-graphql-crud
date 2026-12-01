<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Actions\Items\CreateItem as CreateItemAction;
use App\Models\Item;
use App\Models\User;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final readonly class CreateItem
{
    public function __construct(private CreateItemAction $createItem)
    {
    }

    /**
     * Resolve the createItem mutation.
     */
    public function __invoke(mixed $root, array $args, GraphQLContext $context): Item
    {
        $user = $context->user();
        assert($user instanceof User);

        return $this->createItem->execute(
            $user,
            $args['title'],
            $args['description'] ?? null,
            $args['status'],
        );
    }
}
