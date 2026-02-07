<?php

namespace Database\Seeders;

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
        // User::factory(10)->create();
        $this->call(RoleAndPermissionSeeder::class);

        $user = User::firstOrCreate(
            ['email' => 'georgekhair@gmail.com'],
            [
                'name'              => 'George Khair',
                'password'          => bcrypt('Test@@123'),         // change as you like
                'email_verified_at' => now(),
            ]
        );
        // assign them the secretary role
        $user->syncRoles(['secretary']);
    }
}
