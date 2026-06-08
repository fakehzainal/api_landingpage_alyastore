<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_place_order(): void
    {
        $category = Category::create(['name' => 'Streaming', 'slug' => 'streaming']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Spotify',
            'type' => 'Premium',
            'duration' => '1 Month',
            'price' => 15000,
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/orders', [
            'customer_name' => 'John Doe',
            'customer_phone' => '081234567890',
            'customer_email' => 'john@example.com',
            'notes' => 'Please activate quickly',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ]
            ]
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.customer_name', 'John Doe')
            ->assertJsonPath('data.total', 30000);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'John Doe',
            'total' => 30000,
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_name' => 'Spotify',
            'quantity' => 2,
            'price' => 15000,
        ]);
    }

    public function test_authenticated_user_can_list_orders(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'customer_name' => 'Jane Doe',
            'customer_phone' => '08987654321',
            'total' => 10000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/orders');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'customer_name',
                        'customer_phone',
                        'total',
                        'status',
                    ]
                ]
            ]);
    }

    public function test_unauthenticated_user_cannot_list_orders(): void
    {
        $response = $this->getJson('/api/orders');

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_show_order(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'customer_name' => 'Jane Doe',
            'customer_phone' => '08987654321',
            'total' => 10000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson("/api/orders/{$order->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.customer_name', 'Jane Doe');
    }

    public function test_authenticated_user_can_update_order(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'customer_name' => 'Jane Doe',
            'customer_phone' => '08987654321',
            'total' => 10000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/orders/{$order->id}", [
            'status' => 'paid',
            'payment_method' => 'Transfer Bank',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'paid',
            'payment_method' => 'Transfer Bank',
        ]);
    }

    public function test_authenticated_user_can_delete_order(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'customer_name' => 'Jane Doe',
            'customer_phone' => '08987654321',
            'total' => 10000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/orders/{$order->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('orders', [
            'id' => $order->id,
        ]);
    }
}
