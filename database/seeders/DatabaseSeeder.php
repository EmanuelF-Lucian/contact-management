<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::factory()->createMany([
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('secret123'),
            ],
            [
                'name' => 'user',
                'email' => 'user@gmail.com',
                'password' => bcrypt('secret123'),
            ],
            [
                'name' => 'guest',
                'email' => 'guest@gmail.com',
                'password' => bcrypt('secret123'),
            ],
        ]);
        $categoryNames = ['Work', 'Personal', 'Family', 'Clients', 'Suppliers', 'Friends', 'Business', 'Other', 'Networking'];

        foreach ($users as $user) {
            foreach ($categoryNames as $name) {
                Category::create([
                    'user_id' => $user->id,
                    'name' => $name,
                ]);
            }

            Contact::factory(15)->recycle($user, $user->categories)->create();
        }
    }
}
