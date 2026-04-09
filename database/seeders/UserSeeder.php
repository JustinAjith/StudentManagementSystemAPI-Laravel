<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Justin Ajith',
                'email' => 'ajith@gmail.com',
                'password' => Hash::make('password'),
                'role' => UserRole::CLARK->value
            ],
        ];

        DB::table('users')->insert($users);
    }
}
