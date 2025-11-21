<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Gọi seeder cho sản phẩm
        $this->call([
            ProductSeeder::class,
        ]);

        // (Tùy chọn) Tạo user test
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test
    }
}
