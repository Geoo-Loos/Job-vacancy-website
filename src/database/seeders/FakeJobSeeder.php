<?php

namespace Database\Seeders;

use App\Models\Employer;
use App\Models\Job;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FakeJobsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $catalog = [
            [
                'employer' => [
                    'name' => 'Guyverso Tech S.A.',
                     'e-mail' =>'justaGuy@gmail.com.br',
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
        $botUser = \App\Models\User::firstOrCreate(
    ['email' => 'bot@vagafantasma.local'],
    [
        'name' => 'Bot Corporativo',
        'password' => bcrypt(\Illuminate\Support\Str::random(24)),
    ]
);
        foreach ($catalog as $item) {

            $employer = Employer::firstOrCreate(
               ['e-mail' => $item['employer']['e-mail']],
    [
        'user_id'  => $botUser->id,
        'name'     => $item['employer']['name'],
        'industry' => $item['employer']['industry'],
        'logo'     => $item['employer']['logo'],
        'logoBg'   => $item['employer']['logoBg'],
    ]
            );


            $employer->jobs()->create([
                'company'      => $employer->name,
                'logo'         => $item['employer']['logo'],
                'logoBg'       => $item['employer']['logoBg'],
                'title'        => $item['job']['title'],
                'location'     => $item['job']['location'],
                'level'        => $item['job']['level'],
                'salary'       => $item['job']['salary'],
                'postedAt'     => $item['job']['postedAt'],
                'applicants'   => $item['job']['applicants'],
                'steps'        => $item['job']['steps'],
                'repostCount'  => $item['job']['repost_count'],
                'repost_count' => $item['job']['repost_count'],
                'tags'         => json_encode($item['job']['tags']),
                'description'  => $item['job']['description'],
                'benefits'     => json_encode($item['job']['benefits']),
            ]);
        }
    }
}
