<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create an Admin user
        User::factory()->admin()->create([
            'nama_lengkap' => 'Admin User',
            'username' => 'admin',
            'password' => Hash::make('12345678'), // Encrypt password
        ]);

        // Create a normal User
        User::factory()->user()->create([
            'nama_lengkap' => 'Regular User',
            'username' => 'user',
            'password' => Hash::make('12345678'), // Encrypt password
        ]);
    }
}
