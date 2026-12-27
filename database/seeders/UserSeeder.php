<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory([
            'name' => "Zulfan",
            'email' => "zulfan@gmail.com",
            'password' => 'password'
        ]);

         UserProfile::factory()->for($user)->create([
            'bio' => 'Ini adalah bio',
            'country' => 'Indonesia',
            'birth_date' => '2004-09-10',
        ]);
    }
}
