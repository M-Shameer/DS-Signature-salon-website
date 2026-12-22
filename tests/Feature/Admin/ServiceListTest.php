<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceListTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_index_lists_service_with_edit_link(): void
    {
        $admin = User::create(['name' => 'Test Admin', 'email' => 'list-admin@example.test', 'password' => 'local-test-only-password', 'role' => 'admin', 'is_active' => true]);
        $category = Category::create(['name' => 'Hair', 'slug' => 'hair', 'is_active' => true]);
        $service = Service::create(['category_id' => $category->id, 'name' => 'Signature Haircut', 'slug' => 'signature-haircut', 'price' => 50, 'price_is_from' => true, 'duration_minutes' => 30, 'is_active' => true]);

        $this->actingAs($admin)->get('/admin/services')
            ->assertOk()
            ->assertSee('Signature Haircut')
            ->assertSee('From $50.00')
            ->assertSee(route('admin.services.edit', $service))
            ->assertSee(route('admin.services.destroy', $service))
            ->assertSee(route('admin.services.create'))
            ->assertDontSee('Create Service')
            ->assertDontSee('name="price_is_from"', false);
    }
}
