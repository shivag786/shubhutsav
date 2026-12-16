<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@shubhutsav.in'],
            ['name' => 'Admin', 'password' => 'Admin@123']
        );

        $this->call(ContentSeeder::class);
    }
}
