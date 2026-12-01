<?php

declare(strict_types=1);

namespace App\Actions\Items;

use App\Models\Item;
use App\Models\User;

final readonly class CreateItem
{
    /**
     * Create an item owned by the given user.
     */
    public function execute(
        User $user,
        string $title,
        ?string $description,
        string $status
    ): Item {
        /** @var Item $item */
        $item = $user->items()->create([
            'title' => $title,
            'description' => $description,
            'status' => $status,
        ]);

        return $item;
    }
}
