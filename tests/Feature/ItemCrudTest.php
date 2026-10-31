<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_guest_cannot_view_items(): void
    {
        $response = $this->get(route('admin.items.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_view_items_list(): void
    {
        Item::factory()->count(3)->create([
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.items.index'));

        $response->assertStatus(200);
        $response->assertSee('Data Items');
    }

    public function test_admin_can_create_an_item(): void
    {
        $itemData = [
            'name' => 'MacBook Pro M3',
            'description' => 'Laptop bertenaga untuk developer.',
            'status' => 'active',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.items.store'), $itemData);

        $response->assertRedirect(route('admin.items.index'));
        $this->assertDatabaseHas('items', [
            'name' => 'MacBook Pro M3',
            'created_by' => $this->admin->id,
        ]);
    }

    public function test_admin_cannot_create_item_without_name(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.items.store'), [
                'name' => '',
                'status' => 'active',
            ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_admin_can_view_item_details(): void
    {
        $item = Item::factory()->create([
            'name' => 'Spesial Laptop',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.items.show', $item));

        $response->assertStatus(200);
        $response->assertSee('Spesial Laptop');
    }

    public function test_admin_can_update_an_item(): void
    {
        $item = Item::factory()->create([
            'name' => 'Original Name',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->put(route('admin.items.update', $item), [
                'name' => 'Updated Name',
                'status' => 'inactive',
                'description' => 'Deskripsi baru.',
            ]);

        $response->assertRedirect(route('admin.items.index'));
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'name' => 'Updated Name',
            'status' => 'inactive',
        ]);
    }

    public function test_admin_can_delete_an_item(): void
    {
        $item = Item::factory()->create([
            'name' => 'Item to Delete',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.items.destroy', $item));

        $response->assertRedirect(route('admin.items.index'));
        $this->assertDatabaseMissing('items', [
            'id' => $item->id,
        ]);
    }
}
