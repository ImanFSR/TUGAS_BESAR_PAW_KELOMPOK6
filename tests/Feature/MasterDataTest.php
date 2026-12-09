<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private function make(string $role = 'owner', string $email = 'o@t.test'): User
    {
        return User::create(['name' => ucfirst($role), 'email' => $email, 'password' => 'password12', 'role' => $role, 'is_active' => true]);
    }

    public function test_staf_cannot_open_master_pages(): void
    {
        $staf = $this->make('staf', 's@t.test');
        $this->actingAs($staf)->get('/categories')->assertForbidden();
        $this->actingAs($staf)->get('/users')->assertForbidden();
    }

    public function test_category_crud_and_validation(): void
    {
        $owner = $this->make();
        $this->actingAs($owner)->get('/categories')->assertOk()->assertSee('Master');

        $this->actingAs($owner)->post('/categories', ['name' => 'Frozen Pack'])->assertRedirect('/categories');
        $cat = Category::where('name', 'Frozen Pack')->firstOrFail();

        $this->actingAs($owner)->post('/categories', ['name' => 'Frozen Pack'])->assertSessionHasErrors('name');
        $this->actingAs($owner)->post('/categories', ['name' => ''])->assertSessionHasErrors('name');

        $this->actingAs($owner)->get('/categories'); // buang old-input dari percobaan gagal di atas
        $this->actingAs($owner)->get("/categories/{$cat->id}/edit")->assertOk()->assertSee('Frozen Pack');
        $this->actingAs($owner)->put("/categories/{$cat->id}", ['name' => 'Frozen'])->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['name' => 'Frozen']);

        $this->actingAs($owner)->delete("/categories/{$cat->id}")->assertRedirect('/categories');
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $owner = $this->make();
        $cat = Category::create(['name' => 'Mini']);
        Menu::create(['category_id' => $cat->id, 'name' => 'Adaan', 'price' => 2000, 'stock' => 5, 'min_stock' => 1, 'is_active' => true]);

        $this->actingAs($owner)->delete("/categories/{$cat->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $cat->id]);
    }

    public function test_user_create_validates_and_hashes_password(): void
    {
        $owner = $this->make();
        $this->actingAs($owner)->get('/users/create')->assertOk();

        $this->actingAs($owner)->post('/users', ['name' => 'X', 'email' => 'bad', 'role' => 'staf', 'password' => '123', 'password_confirmation' => '999'])
            ->assertSessionHasErrors(['email', 'password']);

        $this->actingAs($owner)->post('/users', ['name' => 'Kasir Baru', 'email' => 'k@t.test', 'role' => 'staf', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'is_active' => '1'])
            ->assertRedirect('/users');
        $u = User::where('email', 'k@t.test')->firstOrFail();
        $this->assertNotSame('rahasia123', $u->password);
        $this->assertTrue(password_verify('rahasia123', $u->password));

        $this->actingAs($owner)->post('/users', ['name' => 'Dup', 'email' => 'k@t.test', 'role' => 'staf', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertSessionHasErrors('email');
    }

    public function test_user_update_keeps_password_when_blank_and_search_filters(): void
    {
        $owner = $this->make();
        $u = $this->make('staf', 's@t.test');
        $old = $u->password;

        $this->actingAs($owner)->put("/users/{$u->id}", ['name' => 'Staf Baru', 'email' => 's@t.test', 'role' => 'staf', 'password' => '', 'is_active' => '1'])
            ->assertRedirect('/users');
        $this->assertSame($old, $u->fresh()->password);
        $this->assertSame('Staf Baru', $u->fresh()->name);

        $this->actingAs($owner)->get('/users?q=Baru')->assertSee('Staf Baru');
        $this->actingAs($owner)->get('/users?role=owner')->assertDontSee('Staf Baru');
    }

    public function test_owner_cannot_demote_deactivate_or_delete_self(): void
    {
        $owner = $this->make();
        $this->actingAs($owner)->put("/users/{$owner->id}", ['name' => 'Owner', 'email' => 'o@t.test', 'role' => 'staf'])
            ->assertRedirect('/users');
        $owner->refresh();
        $this->assertSame('owner', $owner->role);
        $this->assertTrue($owner->is_active);

        $this->actingAs($owner)->delete("/users/{$owner->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $owner->id]);
    }

    public function test_user_with_orders_cannot_be_deleted(): void
    {
        $owner = $this->make();
        $staf = $this->make('staf', 's@t.test');
        Order::create(['invoice_no' => 'INV-1', 'user_id' => $staf->id, 'channel' => 'dine_in', 'status' => 'pending']);

        $this->actingAs($owner)->delete("/users/{$staf->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $staf->id]);
    }
}
