<?php

namespace Database\Seeders;

use App\Models\Employer;
use App\Models\User;
use App\Services\GeminiService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FakeJobsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $gemini = app(GeminiService::class);

        $catalog = [
            [
                'employer' => [
                    'name' => 'Guyverso Tech S.A.',
                    'industry' => 'Tecnologia',
                    'email' => 'justaGuy@gmail.com.br',
                    'logo' => 'G',
                    'logoBg' => 'bg-indigo-100 text-indigo-700',
                ],
                'job' => [
                    'title' => 'Desenvolvedor Full-Stack Ninja Jedi Sênior (Vaga Júnior)',
                    'location' => 'Híbrido (100% Presencial)',
                    'level' => 'Júnior com 10 anos de exp.',
                    'salary' => 'Salário: A Combinar (Mínimo)',
                    'postedAt' => $now->copy()->subHours(2),
                    'applicants' => 4892,
                    'steps' => 14,
                    'repost_count' => 48,
                    'tags' => ['Sobrinho já contratado', 'Processo de 14 Etapas', 'Salário: A Combinar (Mínimo)'],
                    'description' => 'Buscamos alguém apaixonado por resolver problemas que não existem usando 19 frameworks diferentes. Necessário ter disponibilidade para reuniões que poderiam ser um e-mail e mentalidade de dono (sem participação nos lucros).',
                    'benefits' => ['Day-off no aniversário (se cair no domingo)', 'Café solúvel ilimitado', 'Ambiente tóxico porém descolado'],
                ],
            ],
            [
                'employer' => [
                    'name' => 'Sinergia Disruptiva Ltda',
                    'industry' => 'Consultoria',
                    'email' => 'contato@sinergiadisruptiva.example.com',
                    'logo' => 'S',
                    'logoBg' => 'bg-rose-100 text-rose-700',
                ],
                'job' => [
                    'title' => 'Analista de Sinergia & Planilhas Inúteis',
                    'location' => 'Presencial (Faria Lima)',
                    'level' => 'Pleno (Salário de Estágio)',
                    'salary' => 'R$ 1.850,00 PJ (Sem férias)',
                    'postedAt' => $now->copy()->subMinutes(15),
                    'applicants' => 2310,
                    'steps' => 9,
                    'repost_count' => 22,
                    'tags' => ['Apenas Coleta de Dados', 'Vaga Congelada'],
                    'description' => 'Esta vaga foi aberta exclusivamente para o RH bater a meta mensal de entrevistas e coletar pretensões salariais da concorrência. Você fará um case prático gratuito que será usado pela nossa diretoria.',
                    'benefits' => ['Mesa de ping-pong (proibido jogar)', 'No dress code (exceto sexta, segunda e quarta)', 'Fruta toda quinta-feira'],
                ],
            ],
            [
                'employer' => [
                    'name' => 'Startup Unicórnio Sem Lucro',
                    'industry' => 'Inteligência Artificial',
                    'email' => 'rh@unicorniosemlucro.example.com',
                    'logo' => 'U',
                    'logoBg' => 'bg-amber-100 text-amber-700',
                ],
                'job' => [
                    'title' => 'Estagiário de Inteligência Artificial & Café',
                    'location' => 'Remoto (Mora na Empresa)',
                    'level' => 'Estágio (Exige Pós-Doc)',
                    'salary' => 'Bolsa: Experiência e Visibilidade',
                    'postedAt' => $now->copy()->subDay(),
                    'applicants' => 7104,
                    'steps' => 12,
                    'repost_count' => 35,
                    'tags' => ['Processo de 14 Etapas', 'Salário: A Combinar (Mínimo)'],
                    'description' => 'Procuramos jovem dinâmico cursando ensino superior com 8 anos de experiência comprovada em LLMs, arquitetura de microserviços e conserto de impressora Wi-Fi.',
                    'benefits' => ['Aprendizado acelerado sob pressão extrema', 'Crachá bonito para postar no LinkedIn', 'Água filtrada'],
                ],
            ],
            [
                'employer' => [
                    'name' => 'Família & Negócios Holding',
                    'industry' => 'Holding',
                    'email' => 'talentos@familianegocios.example.com',
                    'logo' => 'F',
                    'logoBg' => 'bg-emerald-100 text-emerald-700',
                ],
                'job' => [
                    'title' => 'Product Owner de Produtos que Nunca Serão Lançados',
                    'location' => 'Híbrido (100% Presencial)',
                    'level' => 'Sênior (Acumula 4 setores)',
                    'salary' => 'Abaixo do piso da categoria',
                    'postedAt' => $now->copy()->subDays(3),
                    'applicants' => 1920,
                    'steps' => 7,
                    'repost_count' => 19,
                    'tags' => ['Sobrinho já contratado', 'Vaga Congelada'],
                    'description' => 'O filho do diretor acabou de voltar de um intercâmbio em Miami e já assumiu a cadeira, mas o compliance exige que a vaga fique no ar por 30 dias. Envie seu currículo para receber um vácuo eterno!',
                    'benefits' => ['Vale-transporte descontado em 60%', 'Cultura de feedback (só negativo)', 'Estacionamento pago pelo colaborador'],
                ],
            ],
            [
                'employer' => [
                    'name' => 'Agência Fogos de Artifício',
                    'industry' => 'Marketing & Growth',
                    'email' => 'vagas@fogosdeartificio.example.com',
                    'logo' => 'A',
                    'logoBg' => 'bg-purple-100 text-purple-700',
                ],
                'job' => [
                    'title' => 'Especialista em Growth Hacking & Milagres',
                    'location' => 'Anywhere (Fuso de Marte)',
                    'level' => 'Pleno (Salário de Estágio)',
                    'salary' => 'Salário: A Combinar (Mínimo)',
                    'postedAt' => $now->copy()->subHours(4),
                    'applicants' => 3450,
                    'steps' => 11,
                    'repost_count' => 41,
                    'tags' => ['Apenas Coleta de Dados', 'Salário: A Combinar (Mínimo)'],
                    'description' => 'Precisamos triplicar o faturamento até sexta-feira com orçamento zero. O processo seletivo inclui gravar um vídeo de 5 minutos em inglês explicando por que você ama trabalhar nos feriados.',
                    'benefits' => ['Gympass plano básico (só dá direito a olhar a academia)', 'Bônus atrelado a metas inatingíveis'],
                ],
            ],
            [
                'employer' => [
                    'name' => 'Banco Dinossauro S.A.',
                    'industry' => 'Financeiro & Legado',
                    'email' => 'carreiras@bancodinossauro.example.com',
                    'logo' => 'B',
                    'logoBg' => 'bg-sky-100 text-sky-700',
                ],
                'job' => [
                    'title' => 'Tech Lead de Legado em COBOL e PHP 4',
                    'location' => 'Presencial (Faria Lima)',
                    'level' => 'Sênior (Acumula 4 setores)',
                    'salary' => 'Compatível com 2004',
                    'postedAt' => $now->copy()->subDays(5),
                    'applicants' => 890,
                    'steps' => 14,
                    'repost_count' => 63,
                    'tags' => ['Vaga Congelada', 'Processo de 14 Etapas'],
                    'description' => 'A vaga está congelada por corte de orçamento desde o governo passado, mas mantemos o anúncio ativo para parecer que estamos em expansão tecnológica.',
                    'benefits' => ['Vale-coxinha', 'Plano de saúde com coparticipação de 99%', 'Reunião de alinhamento às 18h55 de sexta'],
                ],
            ],
        ];

        $logoBgs = [
            'bg-indigo-100 text-indigo-700',
            'bg-rose-100 text-rose-700',
            'bg-amber-100 text-amber-700',
            'bg-emerald-100 text-emerald-700',
            'bg-purple-100 text-purple-700',
            'bg-sky-100 text-sky-700',
        ];

        // Gera 3 itens extras via Gemini e adiciona ao catálogo
        $extraCount = 3;
        for ($i = 0; $i < $extraCount; $i++) {
            try {
                $generated = $gemini->generateSatiricalJobBot();

                $companyName = data_get($generated, 'employer.name') ?: "Corporação Fantasma #{$i}";
                $industry = data_get($generated, 'employer.industry') ?: 'Sinergia Corporativa';
                $fallbackLetter = Str::upper(Str::substr(trim($companyName), 0, 1)) ?: 'V';
                $logoBg = $logoBgs[$i % count($logoBgs)];

                $logoPrompt = "Logo minimalista e moderno para uma empresa satírica chamada '{$companyName}', do setor '{$industry}'. Fundo limpo, ícone geométrico marcante, sem texto longo, estilo vetor corporativo.";
                $storedLogo = $gemini->generateAndStoreImage($logoPrompt, 'logos');

                $botName = data_get($generated, 'bot.name');
                if ($botName) {
                    $avatarPrompt = "Retrato estilizado de avatar corporativo satírico para '{$botName}', cargo '" . data_get($generated, 'bot.role', 'Top Voice') . "', fundo neutro, estilo ilustração digital.";
                    $gemini->generateAndStoreImage($avatarPrompt, 'avatars');
                }

                $catalog[] = [
                    'employer' => [
                        'name' => $companyName,
                        'industry' => $industry,
                        'email' => Str::slug($companyName) . '-' . Str::lower(Str::random(4)) . '@vagafantasma.local',
                        'logo' => $storedLogo ?: $fallbackLetter,
                        'logoBg' => $logoBg,
                    ],
                    'job' => [
                        'title' => data_get($generated, 'job.title') ?: 'Especialista em Alinhamento de Sinergia',
                        'location' => data_get($generated, 'job.location') ?: 'Remoto (Mora na Empresa)',
                        'level' => data_get($generated, 'job.level') ?: 'Júnior com 10 anos de exp.',
                        'salary' => data_get($generated, 'job.salary') ?: 'Salário: A Combinar (Mínimo)',
                        'postedAt' => $now->copy()->subMinutes(rand(10, 480)),
                        'applicants' => rand(500, 9500),
                        'steps' => rand(6, 15),
                        'repost_count' => rand(5, 70),
                        'tags' => data_get($generated, 'job.tags') ?: ['Vaga Congelada', 'Processo de 14 Etapas'],
                        'description' => data_get($generated, 'job.description') ?: 'Vaga fictícia gerada para testar resiliência emocional em processos seletivos.',
                        'benefits' => data_get($generated, 'job.benefits') ?: ['Café solúvel ilimitado', 'Feedback por vácuo'],
                    ],
                ];
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $botUser = User::firstOrCreate(
            ['email' => 'bot@vagafantasma.local'],
            [
                'name' => 'Bot Corporativo',
                'password' => bcrypt(Str::random(24)),
                'role' => 'bot',
                'is_bot' => true,
                'persona' => 'corporate_bot',
                'salary' => '0',
                'exp-years' => '0',
                'bio' => 'Bot automático do sistema.',
            ]
        );

        foreach ($catalog as $item) {
            $email = $item['employer']['email'] ?? Str::slug($item['employer']['name']) . '@vagafantasma.local';

            $employer = Employer::firstOrCreate(
                ['email' => $email],
                [
                    'user_id' => $botUser->id,
                    'name' => $item['employer']['name'],
                    'industry' => $item['employer']['industry'] ?? 'Geral',
                    'logo' => $item['employer']['logo'],
                    'logoBg' => $item['employer']['logoBg'],
                ]
            );

            $employer->jobs()->create([
                'company' => $employer->name,
                'logo' => $item['employer']['logo'],
                'logoBg' => $item['employer']['logoBg'],
                'title' => $item['job']['title'],
                'location' => $item['job']['location'],
                'level' => $item['job']['level'],
                'salary' => $item['job']['salary'],
                'postedAt' => $item['job']['postedAt'],
                'applicants' => $item['job']['applicants'],
                'steps' => $item['job']['steps'],
                'repost_count' => $item['job']['repost_count'],
                'tags' => json_encode($item['job']['tags']),
                'description' => $item['job']['description'],
                'benefits' => json_encode($item['job']['benefits']),
            ]);
        }
    }
}
