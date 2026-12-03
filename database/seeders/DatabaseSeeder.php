<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'System Admin',
            'password' => Hash::make('Admin@12345'),
            'role' => 'admin',
            'phone' => ''
        ]);
        foreach (['Electronics', 'Bags', 'Clothing', 'Books', 'Accessories', 'Documents', 'Other'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
