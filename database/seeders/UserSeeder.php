<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => '1',
        ]);

        User::create([
            'name' => 'Student',
            'email' => 'student@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => '3',
        ]);

        User::create([
            'name' => 'Nurul',
            'email' => 'Nurul@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => '2',
        ]);
        User::create([
            'name' => 'Apis',
            'email' => 'Apis@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => '2',
        ]);
        User::create([
            'name' => 'abil',
            'email' => 'abil@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => '2',
        ]);
        User::create([
            'name' => 'ifan',
            'email' => 'ifan@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => '2',
        ]);
        User::create([
            'name' => 'fitri',
            'email' => 'fitri@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => '2',
        ]);


        // Tambah 20 student random pake factory
        User::factory()->count(5)->create();
    }
}
