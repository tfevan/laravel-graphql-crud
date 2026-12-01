<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Actions\Items\UpdateItem as UpdateItemAction;
use App\Models\Item;
use App\Models\User;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final readonly class UpdateItem
{
    public function __construct(private UpdateItemAction $updateItem)
    {
    }

    /**
     * Resolve the updateItem mutation.
     */
    public function __invoke(mixed $root, array $args, GraphQLContext $context): Item
    {
        $user = $context->user();
        assert($user instanceof User);

        return $this->updateItem->execute(
            $user,
            (string) $args['id'],
            $args['title'],
            $args['description'] ?? null,
            $args['status'],
        );
    }
}
