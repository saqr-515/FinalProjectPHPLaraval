<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // User
        User::create([
            'name' => 'Customer',
            'email' => 'user@user.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $categories = ['Electronics', 'Clothing', 'Books'];

        foreach ($categories as $cat) {
            $category = Category::create(['name' => $cat, 'slug' => Str::slug($cat)]);
            
            for ($i = 1; $i <= 5; $i++) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => "$cat Product $i",
                    'slug' => Str::slug("$cat Product $i"),
                    'description' => "This is a sample description for $cat product $i.",
                    'price' => rand(10, 100),
                    'stock' => rand(5, 20),
                ]);
            }
        }
    }
}
