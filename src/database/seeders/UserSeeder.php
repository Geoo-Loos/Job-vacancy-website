<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;


class UserSeeder extends Seeder
{

     public function run(): void
    {
       User::factory()->bot('recruiter')->create(['first_name' => 'Recrutadora', 'last_name' => 'Automática']);
       User::factory()->bot('top_voice')->create(['first_name' => 'Enzo', 'last_name' => 'Valentim']);
       User::factory(5)->bot('candidate')->create();
    }
}
