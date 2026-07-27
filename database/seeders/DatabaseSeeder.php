<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Bài 02: Tạo 5 categories, mỗi category 10 products
        \App\Models\Category::factory(5)
            ->has(\App\Models\Product::factory(10))
            ->create();

        // Bài 04: Seed Students & Courses
        $this->call(StudentCourseSeeder::class);

        // Bài 05: Tạo User mẫu kèm Profile
        $user = User::factory()->create([
            'name' => 'Nguyen Van A',
            'email' => 'test@example.com',
        ]);
        Profile::factory()->create([
            'user_id' => $user->id,
            'address' => '123 Đường Lê Lợi, Quận 1, TP.HCM',
            'phone' => '0901234567',
        ]);

        // Tạo thêm 5 users với profile tự động
        User::factory(5)
            ->has(Profile::factory())
            ->create();
    }
}

