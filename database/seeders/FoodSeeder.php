<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('food')->insert([
            [
                'category_id' => 1, // သင့် database ထဲရှိ category အလိုက် id ထည့်ရန်
                'name' => 'Smoky House Burger',
                'description' => 'Beef, cheddar, charred onions, lettuce, house sauce.',
                'price' => 12500,
                'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=86',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'name' => 'Garden Fire Pizza',
                'description' => 'Mozzarella, peppers, basil, chili honey.',
                'price' => 18500,
                'image' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=800&q=86',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'name' => 'Sesame Chicken Noodles',
                'description' => 'Chicken, sesame, greens, savory soy glaze.',
                'price' => 9500,
                'image' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=800&q=86',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'name' => 'Creamy Iced Coffee',
                'description' => 'Espresso, milk, light cream, ice.',
                'price' => 4500,
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=800&q=86',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4,
                'name' => 'Dark Chocolate Cake',
                'description' => 'Rich chocolate sponge, ganache, cocoa.',
                'price' => 6500,
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=86',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2, // သက်ဆိုင်ရာ Category ID
                'name' => 'Crispy Chicken Bowl',
                'description' => 'Crispy chicken, rice, greens, pickled vegetables.',
                'price' => 10500,
                'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&q=86',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

}
