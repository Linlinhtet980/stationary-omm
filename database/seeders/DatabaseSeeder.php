<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use App\Models\Staff;
use App\Models\Type;
use App\Models\Item;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ERD's `role` table is shared by staff and customer.
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Default admin account so the Admin module is usable immediately
        // after `php artisan migrate --seed`. Change this password right
        // after first login in any real deployment.
        Staff::firstOrCreate(
            ['email' => 'admin@schoolstash.test'],
            [
                'role_id' => $adminRole->id,
                'name' => 'SchoolStash Admin',
                'phone' => '09700000000',
                'password' => Hash::make('password123'),
                'status' => 'active',
            ]
        );

        $categories = [
            ['name' => 'Pens & Pencils', 'icon' => '✏️'],
            ['name' => 'Notebooks', 'icon' => '📓'],
            ['name' => 'Art Supplies', 'icon' => '🎨'],
            ['name' => 'Backpacks', 'icon' => '🎒'],
            ['name' => 'Desk Decor', 'icon' => '🖼️'],
            ['name' => 'Accessories', 'icon' => '📎'],
        ];

        foreach ($categories as $cat) {
            $category = Category::create($cat);

            // one default "General" type per category so items always have a type_id
            $generalType = Type::create([
                'category_id' => $category->id,
                'name' => 'General',
            ]);

            if ($cat['name'] === 'Pens & Pencils') {
                $gel = Type::create(['category_id' => $category->id, 'name' => 'Gel Pens']);
                $ball = Type::create(['category_id' => $category->id, 'name' => 'Ballpoint']);

                Item::create([
                    'type_id' => $ball->id,
                    'name' => 'Pilot G2 Pen',
                    'slug' => Str::slug('Pilot G2 Pen'),
                    'price' => 1500,
                    'stock_quantity' => 120,
                    'description' => 'Smooth-writing gel pen, comfortable grip, archival quality ink.',
                ]);

                Item::create([
                    'type_id' => $gel->id,
                    'name' => 'Milk Tea Pastel Gel Set',
                    'slug' => Str::slug('Milk Tea Pastel Gel Set'),
                    'price' => 8900,
                    'stock_quantity' => 40,
                    'description' => 'A dreamy 5-color pastel gel pen set inspired by milk tea shades.',
                    'is_popular' => true,
                ]);

                Item::create([
                    'type_id' => $ball->id,
                    'name' => 'Pastel Highlighters',
                    'slug' => Str::slug('Pastel Highlighters'),
                    'price' => 3500,
                    'stock_quantity' => 60,
                    'description' => 'Soft pastel highlighter set, 6 dreamy colors.',
                ]);
            }

            if ($cat['name'] === 'Notebooks') {
                Item::create([
                    'type_id' => $generalType->id,
                    'name' => 'Lavender Cat Dreams Journal',
                    'slug' => Str::slug('Lavender Cat Dreams Journal'),
                    'price' => 12500,
                    'stock_quantity' => 25,
                    'description' => 'A4 Hardcover Notebook - Lavender Dream. We desire your brightest ideas in our premium A4 hardcover notebook. Features 120gsm bleed-proof paper, soft-touch lavender finish, and 180 dotted pages perfect for journaling or sketching.',
                    'is_new' => true,
                ]);

                Item::create([
                    'type_id' => $generalType->id,
                    'name' => 'A4 Notebook',
                    'slug' => Str::slug('A4 Notebook Classic'),
                    'price' => 3500,
                    'stock_quantity' => 80,
                    'description' => 'Classic A4 ruled notebook, 100 pages.',
                ]);
            }

            if ($cat['name'] === 'Art Supplies') {
                Item::create([
                    'type_id' => $generalType->id,
                    'name' => 'Spring Bloom Washi Set',
                    'slug' => Str::slug('Spring Bloom Washi Set'),
                    'price' => 6200,
                    'stock_quantity' => 35,
                    'description' => 'A set of 5 floral washi tape rolls for journaling and decorating.',
                ]);

                Item::create([
                    'type_id' => $generalType->id,
                    'name' => 'Maped Scissor',
                    'slug' => Str::slug('Maped Scissor'),
                    'price' => 2500,
                    'stock_quantity' => 50,
                    'description' => 'Safe, sharp scissors with an ergonomic soft grip.',
                ]);
            }

            if ($cat['name'] === 'Accessories') {
                Item::create([
                    'type_id' => $generalType->id,
                    'name' => 'Strawberry Berry Combo',
                    'slug' => Str::slug('Strawberry Berry Combo'),
                    'price' => 5500,
                    'stock_quantity' => 30,
                    'description' => 'A cute strawberry-themed desk accessory combo set.',
                ]);

                Item::create([
                    'type_id' => $generalType->id,
                    'name' => 'Cat Shaped Paper Clips',
                    'slug' => Str::slug('Cat Shaped Paper Clips'),
                    'price' => 3200,
                    'stock_quantity' => 70,
                    'description' => 'Adorable cat-shaped paper clips, pack of 12.',
                ]);

                Item::create([
                    'type_id' => $generalType->id,
                    'name' => 'Geometry Set & Ruler',
                    'slug' => Str::slug('Geometry Set Ruler'),
                    'price' => 12000,
                    'stock_quantity' => 20,
                    'description' => 'Complete geometry set with compass, protractor, and rulers.',
                ]);
            }

            if ($cat['name'] === 'Desk Decor') {
                Item::create([
                    'type_id' => $generalType->id,
                    'name' => 'Cloud Mesh Organizer',
                    'slug' => Str::slug('Cloud Mesh Organizer'),
                    'price' => 18000,
                    'stock_quantity' => 15,
                    'description' => 'A cloud-shaped mesh desk organizer to keep your stash tidy.',
                ]);

                Item::create([
                    'type_id' => $generalType->id,
                    'name' => 'Moonlight Study Lamp',
                    'slug' => Str::slug('Moonlight Study Lamp'),
                    'price' => 45000,
                    'stock_quantity' => 10,
                    'description' => 'A warm, adjustable LED study lamp for late-night homework sessions.',
                ]);
            }
        }
    }
}
