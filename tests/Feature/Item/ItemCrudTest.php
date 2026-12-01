<?php

declare(strict_types=1);

namespace Tests\Feature\Item;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithGraphQL;
use Tests\TestCase;

final class ItemCrudTest extends TestCase
{
    use InteractsWithGraphQL;
    use RefreshDatabase;

    private const string LIST_ITEMS = '{ items { id title description status } }';

    private const string CREATE_ITEM = <<<'GRAPHQL'
        mutation CreateItem($input: ItemInput!) {
            createItem(input: $input) { id title description status }
        }
        GRAPHQL;

    private const string UPDATE_ITEM = <<<'GRAPHQL'
        mutation UpdateItem($id: ID!, $input: ItemInput!) {
            updateItem(id: $id, input: $input) { id title description status }
        }
        GRAPHQL;

    private const string DELETE_ITEM = <<<'GRAPHQL'
        mutation DeleteItem($id: ID!) {
            deleteItem(id: $id)
        }
        GRAPHQL;

    /**
     * Guests cannot list items.
     */
    public function test_guest_cannot_list_items(): void
    {
        $this->sendGraphQL(self::LIST_ITEMS)
            ->assertOk()
            ->assertJsonPath('data', null);
    }

    /**
     * A user only sees their own items, newest first.
     */
    public function test_user_lists_only_their_own_items(): void
    {
        $user = User::factory()->create();
        Item::factory()->for($user)->create(['title' => 'First']);
        Item::factory()->for($user)->create(['title' => 'Second']);
        Item::factory()->create(['title' => 'Someone else']);

        $this->actingAs($user);

        $this->sendGraphQL(self::LIST_ITEMS)
            ->assertOk()
            ->assertJsonCount(2, 'data.items')
            ->assertJsonPath('data.items.0.title', 'Second')
            ->assertJsonPath('data.items.1.title', 'First');
    }

    /**
     * A user can create an item that belongs to them.
     */
    public function test_user_can_create_item(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->sendGraphQL(self::CREATE_ITEM, [
            'input' => ['title' => 'Write tests', 'description' => 'Cover CRUD', 'status' => 'ACTIVE'],
        ])
            ->assertOk()
            ->assertJsonPath('data.createItem.title', 'Write tests')
            ->assertJsonPath('data.createItem.status', 'ACTIVE');

        $this->assertDatabaseHas('items', [
            'user_id' => $user->id,
            'title' => 'Write tests',
            'status' => 'active',
        ]);
    }

    /**
     * Creating an item requires a title.
     */
    public function test_create_item_validates_input(): void
    {
        $this->actingAs(User::factory()->create());

        $this->sendGraphQL(self::CREATE_ITEM, [
            'input' => ['title' => '', 'description' => null, 'status' => 'DRAFT'],
        ])
            ->assertOk()
            ->assertJsonStructure(['errors' => [['message', 'extensions' => ['validation']]]]);

        $this->assertDatabaseCount('items', 0);
    }

    /**
     * A user can update their own item.
     */
    public function test_user_can_update_own_item(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->for($user)->create(['title' => 'Old', 'status' => 'draft']);
        $this->actingAs($user);

        $this->sendGraphQL(self::UPDATE_ITEM, [
            'id' => (string) $item->id,
            'input' => ['title' => 'New', 'description' => null, 'status' => 'ARCHIVED'],
        ])
            ->assertOk()
            ->assertJsonPath('data.updateItem.title', 'New')
            ->assertJsonPath('data.updateItem.status', 'ARCHIVED');

        $this->assertDatabaseHas('items', ['id' => $item->id, 'title' => 'New', 'status' => 'archived']);
    }

    /**
     * A user cannot update an item owned by someone else.
     */
    public function test_user_cannot_update_another_users_item(): void
    {
        $item = Item::factory()->create(['title' => 'Untouched']);
        $this->actingAs(User::factory()->create());

        $this->sendGraphQL(self::UPDATE_ITEM, [
            'id' => (string) $item->id,
            'input' => ['title' => 'Hacked', 'description' => null, 'status' => 'DRAFT'],
        ])
            ->assertOk()
            ->assertJsonPath('errors.0.message', 'Item not found.');

        $this->assertDatabaseHas('items', ['id' => $item->id, 'title' => 'Untouched']);
    }

    /**
     * A user can delete their own item.
     */
    public function test_user_can_delete_own_item(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->for($user)->create();
        $this->actingAs($user);

        $this->sendGraphQL(self::DELETE_ITEM, ['id' => (string) $item->id])
            ->assertOk()
            ->assertJsonPath('data.deleteItem', true);

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    /**
     * A user cannot delete an item owned by someone else.
     */
    public function test_user_cannot_delete_another_users_item(): void
    {
        $item = Item::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->sendGraphQL(self::DELETE_ITEM, ['id' => (string) $item->id])
            ->assertOk()
            ->assertJsonPath('errors.0.message', 'Item not found.');

        $this->assertDatabaseHas('items', ['id' => $item->id]);
    }
}
