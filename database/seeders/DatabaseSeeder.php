<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\ProjectSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan role & permission seeder
        $this->call(RolePermissionSeeder::class);

        // Buat admin
        $admin = User::factory()->create([
            'name' => 'Test Admin',
            'email' => 'admin@gmail.com',
        ]);
        $admin->assignRole('admin'); // ← tambahkan role admin

        // Buat user biasa
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@gmail.com',
        ]);
        $user->assignRole('user'); // ← tambahkan role user

        // Generate 20 random users
        $users = User::factory(20)->create();

        // User pertama jadi admin
        $users->first()->assignRole('admin');

        // Sisanya assign role user
        $users->skip(1)->each(function ($u) {
            $u->assignRole('user');
        });

        $this->call([
            ProjectSeeder::class,
        ]);
    }
}
