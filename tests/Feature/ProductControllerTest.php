<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_products(): void
    {
        $category = Category::create([
            'name' => 'Streaming',
            'slug' => 'streaming',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Spotify',
            'type' => 'Premium',
            'duration' => '1 Month',
            'price' => 15000,
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'category_id',
                        'name',
                        'type',
                        'duration',
                        'price',
                        'is_active',
                        'category',
                    ]
                ]
            ]);
    }

    public function test_can_filter_products_by_category(): void
    {
        $cat1 = Category::create(['name' => 'Streaming', 'slug' => 'streaming']);
        $cat2 = Category::create(['name' => 'Editing', 'slug' => 'editing']);

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Spotify',
            'type' => 'Premium',
            'duration' => '1 Month',
            'price' => 15000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $cat2->id,
            'name' => 'Capcut',
            'type' => 'Pro',
            'duration' => '1 Month',
            'price' => 20000,
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/products?category=streaming');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Spotify');
    }

    public function test_can_search_products(): void
    {
        $category = Category::create(['name' => 'Streaming', 'slug' => 'streaming']);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Spotify Premium',
            'type' => 'Premium',
            'duration' => '1 Month',
            'price' => 15000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Netflix Premium',
            'type' => 'Ultra HD',
            'duration' => '1 Month',
            'price' => 50000,
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/products?search=Spotify');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Spotify Premium');
    }

    public function test_can_sort_products_by_price(): void
    {
        $category = Category::create(['name' => 'Streaming', 'slug' => 'streaming']);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Cheap Product',
            'type' => 'Type A',
            'duration' => '1 Month',
            'price' => 1000,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Expensive Product',
            'type' => 'Type B',
            'duration' => '1 Month',
            'price' => 9999,
            'is_active' => true,
        ]);

        $responseAsc = $this->getJson('/api/products?sort=price-asc');
        $responseAsc->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Cheap Product');

        $responseDesc = $this->getJson('/api/products?sort=price-desc');
        $responseDesc->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Expensive Product');
    }

    public function test_authenticated_user_can_create_product(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Streaming', 'slug' => 'streaming']);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/products', [
            'category_id' => $category->id,
            'name' => 'New Product',
            'type' => 'Premium',
            'duration' => '1 Month',
            'price' => 15000,
            'is_active' => true,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('products', [
            'name' => 'New Product',
            'price' => 15000,
        ]);
    }

    public function test_unauthenticated_user_cannot_create_product(): void
    {
        $category = Category::create(['name' => 'Streaming', 'slug' => 'streaming']);

        $response = $this->postJson('/api/products', [
            'category_id' => $category->id,
            'name' => 'New Product',
            'type' => 'Premium',
            'duration' => '1 Month',
            'price' => 15000,
        ]);

        $response->assertStatus(401);
    }

    public function test_can_show_product(): void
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

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Spotify');
    }

    public function test_authenticated_user_can_update_product(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Streaming', 'slug' => 'streaming']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Old Product',
            'type' => 'Premium',
            'duration' => '1 Month',
            'price' => 10000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Product',
            'price' => 12000,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product',
            'price' => 12000,
        ]);
    }

    public function test_authenticated_user_can_delete_product(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Streaming', 'slug' => 'streaming']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'To Be Deleted',
            'type' => 'Premium',
            'duration' => '1 Month',
            'price' => 10000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
