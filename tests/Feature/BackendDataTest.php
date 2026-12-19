<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackendDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeders_are_repeatable_without_creating_sample_users(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('company_profiles', 1);
        $this->assertDatabaseCount('products', 11);
        $this->assertDatabaseHas('company_profiles', [
            'name' => 'Công ty TNHH Nước Đá Sài Gòn Ice',
            'email' => 'lienhe@saigonice.example',
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }
}
