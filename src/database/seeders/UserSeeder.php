<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;


class UserSeeder extends Seeder
{

     public function run(): void
    {
       User::factory()->bot('recruiter')->create([
    'name' => 'Recrutadora Automática',
]);

User::factory()->bot('top_voice')->create([
    'name' => 'Enzo Valentim',
]);

User::factory(5)->bot('candidate')->create();
    }
}
