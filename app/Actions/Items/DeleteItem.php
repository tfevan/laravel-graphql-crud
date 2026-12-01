<?php

declare(strict_types=1);

namespace App\Actions\Items;

use App\Exceptions\ItemNotFoundException;
use App\Models\User;

final readonly class DeleteItem
{
    /**
     * Delete an item, but only when the given user owns it.
     */
    public function execute(User $user, string $id): void
    {
        $item = $user->items()->find($id) ?? throw new ItemNotFoundException();

        $item->delete();
    }
}
