<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final readonly class Items
{
    /**
     * Resolve the items owned by the authenticated user, newest first.
     *
     * @return Collection<int, Item>
     */
    public function __invoke(mixed $root, array $args, GraphQLContext $context): Collection
    {
        $user = $context->user();
        assert($user instanceof User);

        return $user->items()->orderByDesc('id')->get();
    }
}
