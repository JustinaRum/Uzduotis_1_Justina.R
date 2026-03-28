<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Owner;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Owner::factory(10)
            ->create()
            ->each(function ($owner) {
                Car::factory(rand(1, 3))->create([
                    'owner_id' => $owner->id,
                ]);
            });
    }
}
User::create([
    'name' => 'Administratorius',
    'email' => 'admin@test.lt',
    'password' => bcrypt('12345678'),
    'role' => 'admin',
]);

User::create([
    'name' => 'Peržiūros vartotojas',
    'email' => 'viewer@test.lt',
    'password' => bcrypt('12345678'),
    'role' => 'viewer',
]);
