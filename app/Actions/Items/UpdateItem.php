<?php

declare(strict_types=1);

namespace App\Actions\Items;

use App\Exceptions\ItemNotFoundException;
use App\Models\Item;
use App\Models\User;

final readonly class UpdateItem
{
    /**
     * Update an item, but only when the given user owns it.
     */
    public function execute(
        User $user,
        string $id,
        string $title,
        ?string $description,
        string $status
    ): Item {
        /** @var Item $item */
        $item = $user->items()->find($id) ?? throw new ItemNotFoundException();

        $item->update([
            'title' => $title,
            'description' => $description,
            'status' => $status,
        ]);

        return $item;
    }
}
