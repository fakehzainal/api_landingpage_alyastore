<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_categories(): void
    {
        Category::create([
            'name' => 'Streaming',
            'slug' => 'streaming',
            'description' => 'Streaming platforms',
        ]);

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'slug',
                        'description',
                        'products_count',
                    ]
                ]
            ]);
    }

    public function test_can_show_category(): void
    {
        $category = Category::create([
            'name' => 'Streaming',
            'slug' => 'streaming',
            'description' => 'Streaming platforms',
        ]);

        $response = $this->getJson("/api/categories/{$category->slug}");

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Streaming');
    }

    public function test_authenticated_user_can_create_category(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/categories', [
            'name' => 'New Category',
            'description' => 'New Description',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'New Category');

        $this->assertDatabaseHas('categories', [
            'name' => 'New Category',
            'slug' => 'new-category',
        ]);
    }

    public function test_unauthenticated_user_cannot_create_category(): void
    {
        $response = $this->postJson('/api/categories', [
            'name' => 'New Category',
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_update_category(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Old Category',
            'slug' => 'old-category',
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/categories/{$category->slug}", [
            'name' => 'Updated Category',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
            'slug' => 'updated-category',
        ]);
    }

    public function test_authenticated_user_can_delete_category(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'To Be Deleted',
            'slug' => 'to-be-deleted',
        ]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/categories/{$category->slug}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }
}
