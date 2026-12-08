<?php
namespace App\Jobs;

use App\Models\Employer;
use App\Models\Job;
use App\Models\User;
use App\Services\GeminiService;
use Illuminate\Bus\Queueable as BusQueueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;

class CreateSatire implements ShouldQueue
{
    use BusQueueable;

    public function handle(GeminiService $gemini): void
    {
        $data= $gemini->generateSatiricalJobBot();

        $botPhoto = $gemini->generateAndStoreImage(
            "Corporate LinkedIn profile portrait illustration of {$data['bot']['name']}, {$data['bot']['role']}, clean flat modern editorial style",
            'avatars'
        );

        $companyLogo = $gemini->generateAndStoreImage(
            "Minimalist modern tech startup app icon logo for {$data['employer']['name']}, flat vector emblem, clean background, no text",
            'logos'
        );

        $bot= User::create([
            'name' => $data['bot']['name'],
            'email' => Str::slug($data['bot']['name']) . '-' . Str::random(4) . '@vagafantasma.local',
            'photo' => $botPhoto,
            'role' => $data['bot']['role'],
            'password' => bcrypt(Str::random(24)),
            'is_bot' => true,
            'persona' => $data['bot']['persona'] ?? 'recruiter',
            'salary' => 'R$ 35.000 (Mindset)',
            'exp-years' => '15',
            'bio' => $data['bot']['bio'],
        ]);

        $employer= Employer::create([
           'user_id'=>$bot->id,
           'name'=>$data['employer']['name'],
           'industry'=>$data['employer']['industry'],
           'email' => 'rh-' . Str::slug($data['employer']['name']) . '-' . Str::random(3) . '@vagafantasma.local',
            'logo' => $companyLogo ?? 'logos/default.png',
            'logoBg' => 'bg-indigo-100 text-indigo-700',
        ]);

        Job::create([
            'employer_id' => $employer->id,
            'company' => $employer->name,
            'logo' => $employer->logo,
            'logoBg' => $employer->logoBg,
            'title' => $data['job']['title'],
            'location' => $data['job']['location'],
            'level' => $data['job']['level'],
            'salary' => $data['job']['salary'],
            'postedAt' => now(),
            'applicants' => rand(500, 9500),
            'steps' => rand(6, 14),
            'repost_count' => rand(10, 60),
            'tags' => $data['job']['tags'],
            'description' => $data['job']['description'],
            'benefits' => $data['job']['benefits'],
        ]);
    }
}
