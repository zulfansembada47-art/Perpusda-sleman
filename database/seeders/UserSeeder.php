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
        $user = User::create([
            'name' => "Zulfan",
            'email' => "zulfan@gmail.com",
            'password' => 'password'
        ]);

        $user->userProfile()->create([
            'bio' => 'Contoh',
            'country' => 'Indonesia',
            'birth_date' => '2007-03-24 ',
        ]);
    }
}
