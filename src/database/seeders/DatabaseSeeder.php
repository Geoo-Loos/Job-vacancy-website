<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
    'name' => 'Luiii',
    'email' => 'Luiii@example.com',
    'role' => 'developer',
    'salary' => 'R$ 5.000',
    'exp-years' => '2',
    'bio' => 'Desenvolvedor em formação.',
        ]);

        $this->call([
            FakeJobsSeeder::class,
            JobSeeder::class
            ]);
    }
}
