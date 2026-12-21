<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Rusdi',
                'email' => 'rusdi@hackuliner.test',
                'password' => 'password'
            ],
            [
                'name' => 'Nadia',
                'email' => 'nadia@hackuliner.test',
                'password' => 'password'
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
        
    }
}
