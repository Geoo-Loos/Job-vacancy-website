<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VagaFantasma | O Maior Portal de Vagas que Não Existem</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#1e1b4b',
                        },
                        ghost: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Animação sutil de flutuação para elementos fantasma */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .animate-float {
            animation: float 3.5s ease-in-out infinite;
        }
        /* Barra de rolagem customizada */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* ========================================================= */
        /* ANIMAÇÃO DO CURRÍCULO RASGANDO E CAINDO NO LIMBO          */
        /* ========================================================= */
        @keyframes cvAppear {
            0% { transform: scale(0.75) translateY(30px) rotate(-3deg); opacity: 0; }
            100% { transform: scale(1) translateY(0) rotate(0deg); opacity: 1; }
        }

        @keyframes slashLine {
            0% { transform: scaleY(0); opacity: 0; }
            20% { opacity: 1; }
            100% { transform: scaleY(1); opacity: 0; }
        }

        @keyframes tearLeft {
            0% { transform: translate(0, 0) rotate(0deg); opacity: 1; }
            25% { transform: translate(-18px, -8px) rotate(-5deg); opacity: 1; }
            100% { transform: translate(-140px, 420px) rotate(-38deg) scale(0.65); opacity: 0; }
        }

        @keyframes tearRight {
            0% { transform: translate(0, 0) rotate(0deg); opacity: 1; }
            25% { transform: translate(18px, -6px) rotate(5deg); opacity: 1; }
            100% { transform: translate(140px, 440px) rotate(42deg) scale(0.65); opacity: 0; }
        }

        @keyframes paperScrap {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); opacity: 1; }
            100% { transform: translate(var(--tx), var(--ty)) rotate(var(--rot)) scale(0.2); opacity: 0; }
        }

        .cv-enter {
            animation: cvAppear 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .cv-tear-left {
            animation: tearLeft 1.25s cubic-bezier(0.55, 0.06, 0.68, 0.19) forwards;
        }

        .cv-tear-right {
            animation: tearRight 1.25s cubic-bezier(0.55, 0.06, 0.68, 0.19) forwards;
        }

        .slash-effect {
            animation: slashLine 0.35s ease-out forwards;
        }

        .paper-scrap {
            animation: paperScrap 1.1s ease-out forwards;
        }

        /* Borda serrilhada para o rasgo no meio do currículo */
        .jagged-left {
            clip-path: polygon(0% 0%, 100% 0%, 96% 8%, 100% 16%, 95% 24%, 100% 32%, 96% 40%, 100% 48%, 95% 56%, 100% 64%, 96% 72%, 100% 80%, 95% 88%, 100% 96%, 97% 100%, 0% 100%);
        }
        .jagged-right {
            clip-path: polygon(4% 0%, 100% 0%, 100% 100%, 1% 100%, 4% 96%, 0% 88%, 4% 80%, 0% 72%, 4% 64%, 0% 56%, 4% 48%, 0% 40%, 4% 32%, 0% 24%, 4% 16%, 0% 8%);
        }
    </style>
</head>


               

                <!-- Container onde os cards das vagas serão renderizados via JS -->
                <div id="jobs-container" class="space-y-4">
                    <!-- Injetado via JavaScript -->
                </div>

            
               
 

    <!-- ===================================================================== -->
    <!-- OVERLAY DE ANIMAÇÃO: CURRÍCULO RASGANDO AO MEIO E CAINDO NO LIMBO     -->
    <!-- ===================================================================== -->
    <div id="cv-shredder-overlay" class="fixed inset-0 z-[60] hidden flex-col items-center justify-center bg-slate-950/85 backdrop-blur-md p-4 select-none overflow-hidden">
        <!-- Status Superior da Animação -->
        <div id="shredder-status-badge" class="mb-6 px-4 py-1.5 rounded-full bg-slate-900 border border-slate-700 text-xs font-semibold text-indigo-300 flex items-center gap-2 shadow-lg">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
            <span id="shredder-status-text">Analisando seu Curriculum Vitae com IA do RH...</span>
        </div>

        <!-- Palco onde a folha de currículo aparece e se parte ao meio -->
        <div id="cv-stage" class="relative w-[310px] sm:w-[360px] h-[420px] sm:h-[460px] flex items-center justify-center">
            
            <!-- Linha de Corte Luminosa no Meio -->
            <div id="cv-slash-beam" class="hidden absolute left-1/2 top-[-15px] bottom-[-15px] w-1 -translate-x-1/2 bg-gradient-to-b from-transparent via-rose-500 to-transparent shadow-[0_0_18px_#f43f5e] z-30 pointer-events-none"></div>

            <!-- Container de Partículas de Papel -->
            <div id="cv-particles" class="absolute inset-0 pointer-events-none z-30"></div>

            <!-- METADE ESQUERDA DO CURRÍCULO -->
            <div id="cv-half-left" class="w-1/2 h-full bg-white rounded-l-xl shadow-2xl border-y border-l border-slate-200 overflow-hidden relative jagged-left">
                <div class="w-[310px] sm:w-[360px] h-full p-5 sm:p-6 flex flex-col justify-between text-slate-800">
                    <!-- Cabeçalho do CV -->
                    <div>
                        <div class="flex items-center gap-3 pb-3 border-b-2 border-brand-600">
                            <div class="w-12 h-12 rounded-full bg-slate-200 border-2 border-brand-500 flex items-center justify-center text-slate-500 shrink-0">
                                <i data-lucide="user" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <div class="text-[10px] font-extrabold tracking-widest text-brand-600 uppercase">Curriculum Vitae</div>
                                <div class="font-display font-extrabold text-sm sm:text-base text-slate-900 leading-tight">Candidato Iludido Silva</div>
                                <div class="text-[10px] text-slate-500">Especialista em Esperar Retorno</div>
                            </div>
                        </div>

                        <!-- Resumo -->
                        <div class="mt-3">
                            <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Objetivo Profissional</div>
                            <p class="text-[10px] text-slate-600 mt-0.5 leading-snug">
                                Trabalhar 12h por dia por salário mínimo, aceitar acúmulo de função e agradecer pelo feedback automático.
                            </p>
                        </div>

                        <!-- Experiência -->
                        <div class="mt-3 space-y-2">
                            <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Experiência Relevante</div>
                            <div class="bg-slate-50 p-2 rounded border border-slate-100">
                                <div class="text-[10px] font-bold text-slate-800">Faz-Tudo Sênior (Salário Júnior)</div>
                                <div class="text-[9px] text-slate-500">2021 - Atual • Empresa Tóxica S.A.</div>
                                <div class="mt-1 h-1.5 w-4/5 bg-slate-200 rounded"></div>
                                <div class="mt-1 h-1.5 w-3/5 bg-slate-200 rounded"></div>
                            </div>
                            <div class="bg-slate-50 p-2 rounded border border-slate-100">
                                <div class="text-[10px] font-bold text-slate-800">Estagiário com 8 Anos de Exp.</div>
                                <div class="text-[9px] text-slate-500">2018 - 2021 • Startup Sem Lucro</div>
                                <div class="mt-1 h-1.5 w-3/4 bg-slate-200 rounded"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Habilidades & Rodapé -->
                    <div>
                        <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400 mb-1">Habilidades & Idiomas</div>
                        <div class="flex flex-wrap gap-1">
                            <span class="px-1.5 py-0.5 bg-indigo-50 text-indigo-700 rounded text-[8px] font-bold">Excel Avançado</span>
                            <span class="px-1.5 py-0.5 bg-indigo-50 text-indigo-700 rounded text-[8px] font-bold">Inglês Fluente</span>
                            <span class="px-1.5 py-0.5 bg-indigo-50 text-indigo-700 rounded text-[8px] font-bold">Resiliência Extrema</span>
                        </div>
                        <div class="mt-3 pt-2 border-t border-slate-100 flex justify-between items-center text-[8px] text-slate-400">
                            <span>CPF: 000.000.000-00</span>
                            <span>Pág. 1/1</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- METADE DIREITA DO CURRÍCULO (Espelho exato deslocado -50% para formar a folha inteira) -->
            <div id="cv-half-right" class="w-1/2 h-full bg-white rounded-r-xl shadow-2xl border-y border-r border-slate-200 overflow-hidden relative jagged-right">
                <div class="w-[310px] sm:w-[360px] h-full -ml-[155px] sm:-ml-[180px] p-5 sm:p-6 flex flex-col justify-between text-slate-800">
                    <!-- Cabeçalho do CV -->
                    <div>
                        <div class="flex items-center gap-3 pb-3 border-b-2 border-brand-600">
                            <div class="w-12 h-12 rounded-full bg-slate-200 border-2 border-brand-500 flex items-center justify-center text-slate-500 shrink-0">
                                <i data-lucide="user" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <div class="text-[10px] font-extrabold tracking-widest text-brand-600 uppercase">Curriculum Vitae</div>
                                <div class="font-display font-extrabold text-sm sm:text-base text-slate-900 leading-tight">Candidato Iludido Silva</div>
                                <div class="text-[10px] text-slate-500">Especialista em Esperar Retorno</div>
                            </div>
                        </div>

                        <!-- Resumo -->
                        <div class="mt-3">
                            <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Objetivo Profissional</div>
                            <p class="text-[10px] text-slate-600 mt-0.5 leading-snug">
                                Trabalhar 12h por dia por salário mínimo, aceitar acúmulo de função e agradecer pelo feedback automático.
                            </p>
                        </div>

                        <!-- Experiência -->
                        <div class="mt-3 space-y-2">
                            <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Experiência Relevante</div>
                            <div class="bg-slate-50 p-2 rounded border border-slate-100">
                                <div class="text-[10px] font-bold text-slate-800">Faz-Tudo Sênior (Salário Júnior)</div>
                                <div class="text-[9px] text-slate-500">2021 - Atual • Empresa Tóxica S.A.</div>
                                <div class="mt-1 h-1.5 w-4/5 bg-slate-200 rounded"></div>
                                <div class="mt-1 h-1.5 w-3/5 bg-slate-200 rounded"></div>
                            </div>
                            <div class="bg-slate-50 p-2 rounded border border-slate-100">
                                <div class="text-[10px] font-bold text-slate-800">Estagiário com 8 Anos de Exp.</div>
                                <div class="text-[9px] text-slate-500">2018 - 2021 • Startup Sem Lucro</div>
                                <div class="mt-1 h-1.5 w-3/4 bg-slate-200 rounded"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Habilidades & Rodapé -->
                    <div>
                        <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400 mb-1">Habilidades & Idiomas</div>
                        <div class="flex flex-wrap gap-1">
                            <span class="px-1.5 py-0.5 bg-indigo-50 text-indigo-700 rounded text-[8px] font-bold">Excel Avançado</span>
                            <span class="px-1.5 py-0.5 bg-indigo-50 text-indigo-700 rounded text-[8px] font-bold">Inglês Fluente</span>
                            <span class="px-1.5 py-0.5 bg-indigo-50 text-indigo-700 rounded text-[8px] font-bold">Resiliência Extrema</span>
                        </div>
                        <div class="mt-3 pt-2 border-t border-slate-100 flex justify-between items-center text-[8px] text-slate-400">
                            <span>CPF: 000.000.000-00</span>
                            <span>Pág. 1/1</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Abismo / Portal do Limbo na parte inferior -->
            <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 w-72 h-10 bg-gradient-to-t from-indigo-600/30 via-purple-600/15 to-transparent rounded-full blur-md pointer-events-none flex items-end justify-center">
                <span class="text-[10px] font-mono uppercase tracking-[0.25em] text-indigo-300/70 pb-1">▼ ABISMO DO RH (/dev/null) ▼</span>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL INTERATIVO: SIMULADOR DE CANDIDATURA / GUPY / REJEIÇÃO 3H DA MANHÃ -->
    <!-- ===================================================================== -->
    <div id="application-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden transform transition-all my-8">
            
            <!-- Header do Modal -->
            <div class="bg-slate-900 text-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="bot" class="w-5 h-5 text-brand-400"></i>
                    <span id="modal-header-title" class="font-display font-bold text-sm">Portal de Recrutamento Interminável v4.2</span>
                </div>
                <button onclick="closeModal()" class="text-slate-400 hover:text-white p-1 rounded-lg transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Corpo Dinâmico do Modal -->
            <div id="modal-body" class="p-6">
                <!-- Conteúdo injetado dinamicamente via JS -->
            </div>
        </div>
    </div>

    <!-- Toast de Notificação Flutuante -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 hidden max-w-sm bg-slate-900 text-white px-4 py-3 rounded-xl shadow-xl border border-slate-700 text-xs flex items-center gap-3">
        <i data-lucide="info" class="w-4 h-4 text-brand-400 shrink-0"></i>
        <span id="toast-msg">Mensagem</span>
    </div>

    <!-- JavaScript com Dados das Vagas e Interatividade -->
    <script>
        // Banco de dados das vagas satíricas
        const ghostJobs = [
            {
                id: 1,
                title: "Desenvolvedor Full-Stack Ninja Jedi Sênior (Vaga Júnior)",
                company: "Gupyverso Tech S.A.",
                logo: "G",
                logoBg: "bg-indigo-100 text-indigo-700",
                location: "Híbrido (100% Presencial)",
                level: "Júnior com 10 anos de exp.",
                salary: "Salário: A Combinar (Mínimo)",
                postedAt: "Repostada há 2 horas (aberta desde 2021)",
                applicants: "4.892 candidatos iludidos",
                steps: 14,
                repostCount: 48,
                tags: ["Sobrinho já contratado", "Processo de 14 Etapas", "Salário: A Combinar (Mínimo)"],
                description: "Buscamos alguém apaixonado por resolver problemas que não existem usando 19 frameworks diferentes. Necessário ter disponibilidade para reuniões que poderiam ser um e-mail e mentalidade de dono (sem participação nos lucros).",
                benefits: ["Day-off no aniversário (se cair no domingo)", "Café solúvel ilimitado", "Ambiente tóxico porém descolado"]
            },
            {
                id: 2,
                title: "Analista de Sinergia & Planilhas Inúteis",
                company: "Sinergia Disruptiva Ltda",
                logo: "S",
                logoBg: "bg-rose-100 text-rose-700",
                location: "Presencial (Faria Lima)",
                level: "Pleno (Salário de Estágio)",
                salary: "R$ 1.850,00 PJ (Sem férias)",
                postedAt: "Há 15 minutos",
                applicants: "2.310 candidatos iludidos",
                steps: 9,
                repostCount: 22,
                tags: ["Apenas Coleta de Dados", "Vaga Congelada"],
                description: "Esta vaga foi aberta exclusivamente para o RH bater a meta mensal de entrevistas e coletar pretensões salariais da concorrência. Você fará um case prático gratuito que será usado pela nossa diretoria.",
                benefits: ["Mesa de ping-pong (proibido jogar)", "No dress code (exceto sexta, segunda e quarta)", "Fruta toda quinta-feira"]
            },
            {
                id: 3,
                title: "Estagiário de Inteligência Artificial & Café",
                company: "Startup Unicórnio Sem Lucro",
                logo: "U",
                logoBg: "bg-amber-100 text-amber-700",
                location: "Remoto (Mora na Empresa)",
                level: "Estágio (Exige Pós-Doc)",
                salary: "Bolsa: Experiência e Visibilidade",
                postedAt: "Há 1 dia",
                applicants: "7.104 candidatos iludidos",
                steps: 12,
                repostCount: 35,
                tags: ["Processo de 14 Etapas", "Salário: A Combinar (Mínimo)"],
                description: "Procuramos jovem dinâmico cursando ensino superior com 8 anos de experiência comprovada em LLMs, arquitetura de microserviços e conserto de impressora Wi-Fi.",
                benefits: ["Aprendizado acelerado sob pressão extrema", "Crachá bonito para postar no LinkedIn", "Água filtrada"]
            },
            {
                id: 4,
                title: "Product Owner de Produtos que Nunca Serão Lançados",
                company: "Família & Negócios Holding",
                logo: "F",
                logoBg: "bg-emerald-100 text-emerald-700",
                location: "Híbrido (100% Presencial)",
                level: "Sênior (Acumula 4 setores)",
                salary: "Abaixo do piso da categoria",
                postedAt: "Há 3 dias",
                applicants: "1.920 candidatos iludidos",
                steps: 7,
                repostCount: 19,
                tags: ["Sobrinho já contratado", "Vaga Congelada"],
                description: "O filho do diretor acabou de voltar de um intercâmbio em Miami e já assumiu a cadeira, mas o compliance exige que a vaga fique no ar por 30 dias. Envie seu currículo para receber um vácuo eterno!",
                benefits: ["Vale-transporte descontado em 60%", "Cultura de feedback (só negativo)", "Estacionamento pago pelo colaborador"]
            },
            {
                id: 5,
                title: "Especialista em Growth Hacking & Milagres",
                company: "Agência Fogos de Artifício",
                logo: "A",
                logoBg: "bg-purple-100 text-purple-700",
                location: "Anywhere (Fuso de Marte)",
                level: "Pleno (Salário de Estágio)",
                salary: "Salário: A Combinar (Mínimo)",
                postedAt: "Há 4 horas",
                applicants: "3.450 candidatos iludidos",
                steps: 11,
                repostCount: 41,
                tags: ["Apenas Coleta de Dados", "Salário: A Combinar (Mínimo)"],
                description: "Precisamos triplicar o faturamento até sexta-feira com orçamento zero. O processo seletivo inclui gravar um vídeo de 5 minutos em inglês explicando por que você ama trabalhar nos feriados.",
                benefits: ["Gympass plano básico (só dá direito a olhar a academia)", "Bônus atrelado a metas inatingíveis"]
            },
            {
                id: 6,
                title: "Tech Lead de Legado em COBOL e PHP 4",
                company: "Banco Dinossauro S.A.",
                logo: "B",
                logoBg: "bg-sky-100 text-sky-700",
                location: "Presencial (Faria Lima)",
                level: "Sênior (Acumula 4 setores)",
                salary: "Compatível com 2004",
                postedAt: "Há 5 dias",
                applicants: "890 candidatos iludidos",
                steps: 14,
                repostCount: 63,
                tags: ["Vaga Congelada", "Processo de 14 Etapas"],
                description: "A vaga está congelada por corte de orçamento desde o governo passado, mas mantemos o anúncio ativo para parecer que estamos em expansão tecnológica.",
                benefits: ["Vale-coxinha", "Plano de saúde com coparticipação de 99%", "Reunião de alinhamento às 18h55 de sexta"]
            }
        ];

        let activeQuickTag = 'all';

        // Cores das tags satíricas
        function getTagStyle(tag) {
            switch (tag) {
                case 'Vaga Congelada':
                    return 'bg-sky-50 text-sky-700 border-sky-200';
                case 'Sobrinho já contratado':
                    return 'bg-amber-50 text-amber-800 border-amber-200';
                case 'Apenas Coleta de Dados':
                    return 'bg-purple-50 text-purple-700 border-purple-200';
                case 'Processo de 14 Etapas':
                    return 'bg-rose-50 text-rose-700 border-rose-200';
                case 'Salário: A Combinar (Mínimo)':
                    return 'bg-slate-100 text-slate-700 border-slate-200';
                default:
                    return 'bg-slate-100 text-slate-700 border-slate-200';
            }
        }

        // Renderiza os cards das vagas na tela
        function renderJobs(jobsList) {
            const container = document.getElementById('jobs-container');
            const emptyState = document.getElementById('empty-state');
            const counter = document.getElementById('results-counter');

            container.innerHTML = '';

            if (jobsList.length === 0) {
                emptyState.classList.remove('hidden');
                counter.textContent = '0 vagas fantasmas encontradas';
                return;
            }

            emptyState.classList.add('hidden');
            counter.textContent = `Mostrando ${jobsList.length} vaga${jobsList.length > 1 ? 's' : ''} fantasma${jobsList.length > 1 ? 's' : ''} altamente improváve${jobsList.length > 1 ? 'is' : 'l'}`;

            jobsList.forEach(job => {
                const tagsHtml = job.tags.map(tag => `
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold border ${getTagStyle(tag)}">
                        ${tag}
                    </span>
                `).join('');

                const card = document.createElement('article');
                card.className = "bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 hover:border-brand-400 hover:shadow-lg hover:shadow-slate-200/60 transition-all group";
                card.innerHTML = `
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl ${job.logoBg} font-display font-extrabold text-xl flex items-center justify-center shrink-0 shadow-inner">
                                ${job.logo}
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-slate-500">${job.company}</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="text-[11px] text-rose-600 font-medium flex items-center gap-1">
                                        <i data-lucide="repeat" class="w-3 h-3"></i> ${job.postedAt}
                                    </span>
                                </div>
                                <h3 class="font-display font-bold text-lg text-slate-900 group-hover:text-brand-600 transition-colors mt-0.5">
                                    ${job.title}
                                </h3>
                                
                                <!-- Metadados da Vaga -->
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-2 text-xs text-slate-600">
                                    <span class="inline-flex items-center gap-1">
                                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                                        ${job.location}
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <i data-lucide="briefcase" class="w-3.5 h-3.5 text-slate-400"></i>
                                        ${job.level}
                                    </span>
                                    <span class="inline-flex items-center gap-1 font-medium text-slate-700">
                                        <i data-lucide="banknote" class="w-3.5 h-3.5 text-emerald-600"></i>
                                        ${job.salary}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Botão Salvar (Sátira) -->
                        <button onclick="showToast('Vaga salva na pasta \"Ilusões para ler depois\".')" title="Salvar vaga" class="self-end sm:self-start p-2 text-slate-400 hover:text-brand-600 hover:bg-brand-50 rounded-lg transition-colors">
                            <i data-lucide="bookmark" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <!-- Descrição Curta -->
                    <p class="mt-3.5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        ${job.description}
                    </p>

                    <!-- Tags Satíricas -->
                    <div class="mt-4 flex flex-wrap gap-2">
                        ${tagsHtml}
                    </div>

                    <!-- Rodapé do Card -->
                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3 text-[11px] text-slate-400">
                            <span class="flex items-center gap-1">
                                <i data-lucide="users" class="w-3.5 h-3.5"></i>
                                ${job.applicants}
                            </span>
                            <span>•</span>
                            <span class="text-slate-500 font-medium">${job.steps} etapas eliminatórias</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <button onclick="triggerTearAnimation(() => instantReject('${job.title.replace(/'/g, "\\'")}', '${job.company.replace(/'/g, "\\'")}'), 'Processando rejeição instantânea...')" 
                                class="px-3 py-2 text-xs font-semibold text-slate-600 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-colors">
                                Rejeição Rápida (3h AM)
                            </button>
                            <button onclick="startApplication(${job.id})" 
                                class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all flex items-center gap-1.5 active:scale-95">
                                <span>Candidatar-se</span>
                                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });

            // Re-inicializa os ícones Lucide nos novos elementos
            lucide.createIcons();
        }

        // Filtragem e Ordenação
        function filterJobs() {
            const query = document.getElementById('search-input').value.toLowerCase().trim();
            const location = document.getElementById('location-filter').value;
            const level = document.getElementById('level-filter').value;
            const sortBy = document.getElementById('sort-select').value;

            let filtered = ghostJobs.filter(job => {
                const matchesQuery = !query || 
                    job.title.toLowerCase().includes(query) || 
                    job.company.toLowerCase().includes(query) ||
                    job.description.toLowerCase().includes(query);
                
                const matchesLocation = location === 'all' || job.location === location;
                const matchesLevel = level === 'all' || job.level === level;
                const matchesTag = activeQuickTag === 'all' || job.tags.includes(activeQuickTag);

                return matchesQuery && matchesLocation && matchesLevel && matchesTag;
            });

            if (sortBy === 'steps') {
                filtered.sort((a, b) => b.steps - a.steps);
            } else if (sortBy === 'repost') {
                filtered.sort((a, b) => b.repostCount - a.repostCount);
            }

            renderJobs(filtered);
        }

        // Filtro por Quick Tag
        function quickTag(tag) {
            activeQuickTag = tag;
            
            // Atualiza visual das pílulas
            document.querySelectorAll('.tag-pill').forEach(btn => {
                if ((tag === 'all' && btn.textContent.trim() === 'Todas') || btn.textContent.includes(tag)) {
                    btn.className = 'tag-pill active px-3 py-1 rounded-full bg-brand-600 text-white font-medium transition-all';
                } else {
                    btn.className = 'tag-pill px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition-all';
                }
            });

            filterJobs();
        }

        function resetFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('location-filter').value = 'all';
            document.getElementById('level-filter').value = 'all';
            quickTag('all');
        }

        // =================================================================
        // INTERAÇÕES DO MODAL (CANDIDATURA DE 50 ETAPAS & REJEIÇÃO 3H AM)
        // =================================================================
        function openModal(title, htmlContent) {
            document.getElementById('modal-header-title').textContent = title;
            document.getElementById('modal-body').innerHTML = htmlContent;
            const modal = document.getElementById('application-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            lucide.createIcons();
        }

        function closeModal() {
            const modal = document.getElementById('application-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Simula o formulário interminável estilo Gupy
        function startApplication(jobId) {
            const job = ghostJobs.find(j => j.id === jobId);
            if (!job) return;

            const html = `
                <div class="space-y-4">
                    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-3.5">
                        <p class="text-xs font-bold text-indigo-900">${job.title}</p>
                        <p class="text-[11px] text-indigo-700 mt-0.5">${job.company} • Etapa 1 de 50</p>
                        <div class="w-full bg-indigo-200 h-1.5 rounded-full mt-2 overflow-hidden">
                            <div class="bg-brand-600 h-full w-[2%]"></div>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">1. Anexe seu PDF (vamos ignorar e pedir tudo abaixo):</label>
                            <div class="border-2 border-dashed border-slate-200 rounded-xl p-3 text-center text-slate-400 bg-slate-50">
                                currículo_final_agora_vai_v9.pdf (Carregado)
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">2. Digite manualmente o nome da escola onde você fez a 3ª série:</label>
                            <input type="text" placeholder="Obrigatório para vaga de TI" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">3. Se a empresa fosse um eletrodoméstico, qual seria?</label>
                            <select class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white">
                                <option>Uma AirFryer que promete muito e queima o pão</option>
                                <option>Um micro-ondas fazendo barulho às 3 da manhã</option>
                                <option>Uma geladeira vazia com adesivo motivacional</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">4. Pretensão Salarial (Valores acima de 1 salário serão descartados):</label>
                            <input type="text" value="R$ 1.412,00 (Aceito pagamento em elogios)" class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-slate-50 text-slate-600">
                        </div>
                    </div>

                    <div class="pt-3 flex flex-col sm:flex-row gap-2 justify-end border-t border-slate-100">
                        <button onclick="closeModal()" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800">Desistir com Dignidade</button>
                        <button onclick="triggerTearAnimation(() => instantReject('${job.title.replace(/'/g, "\\'")}', '${job.company.replace(/'/g, "\\'")}'), 'Enviando seu esforço de 50 etapas ao limbo...')" class="px-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm">
                            Finalizar e Enviar Currículo
                        </button>
                    </div>
                </div>
            `;
            openModal("Etapa 1/50 — Cadastro Redundante", html);
        }

        // Simula o e-mail de rejeição enviado às 3h da manhã
        function instantReject(jobTitle, companyName) {
            const html = `
                <div class="space-y-4">
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs space-y-2">
                        <div class="flex justify-between items-center text-[11px] text-slate-400 border-b border-slate-200 pb-2">
                            <span>De: <strong>no-reply@gupyverso-fantasma.com.br</strong></span>
                            <span>Dom, 03:14 AM</span>
                        </div>
                        <p class="font-bold text-slate-800 pt-1">Assunto: Atualização sobre sua candidatura para ${jobTitle}</p>
                        <p class="text-slate-600 leading-relaxed">
                            Olá, <strong>Candidato(a) #84.912</strong>!
                        </p>
                        <p class="text-slate-600 leading-relaxed">
                            Agradecemos imensamente o tempo que você dedicou preenchendo nosso formulário de 50 páginas para a <strong>${companyName}</strong>. Seu perfil é simplesmente brilhante!
                        </p>
                        <p class="text-slate-600 leading-relaxed">
                            No entanto, decidimos seguir com outro candidato (o sobrinho do diretor) que possuía maior aderência cultural ao nosso propósito. Manteremos seu currículo rasgado em nosso <strong>Banco de Talentos</strong> pelos próximos 400 anos!
                        </p>
                    </div>
                    <button onclick="closeModal(); showToast('Feedback automático lido com sucesso!')" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-colors">
                        Agradecer no LinkedIn pela Oportunidade
                    </button>
                </div>
            `;
            openModal("E-mail Automático Recebido", html);
        }

        // Simulador de Teste de Perfil / Fit Cultural
        function openGupySimulator() {
            const html = `
                <div class="space-y-4 text-xs">
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-amber-900">
                        <strong>Aviso da IA:</strong> Suas respostas serão avaliadas por um gerador de números aleatórios.
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">1. Qual animal melhor representa sua entrega sob pressão?</label>
                        <select class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white">
                            <option>Uma capivara zen ignorando incêndios em produção</option>
                            <option>Um hamster correndo na rodinha sem sair do lugar</option>
                            <option>Um polvo respondendo 6 grupos de Slack ao mesmo tempo</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">2. Você aceita receber salário emocional em formato de aplausos na varanda?</label>
                        <select class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white">
                            <option>Sim, é meu maior sonho corporativo</option>
                            <option>Com certeza, pagar boletos é superestimado</option>
                        </select>
                    </div>
                    <button onclick="triggerTearAnimation(() => instantReject('Qualquer Vaga do Portal', 'Algoritmo Implacável S.A.'), 'Calculando seu Fit Cultural com a IA...')" class="w-full py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl shadow-sm">
                        Calcular Meu Fit Cultural
                    </button>
                </div>
            `;
            openModal("Simulador de Triagem por IA", html);
        }

        // Modal de Upload para o Limbo com animação de rasgo
        function openLimboUpload() {
            const html = `
                <div class="text-center space-y-4 py-2">
                    <div class="w-14 h-14 bg-indigo-100 text-brand-600 rounded-2xl flex items-center justify-center mx-auto">
                        <i data-lucide="scissors" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h4 class="font-display font-bold text-base text-slate-900">Triturador & Rasgador Digital de Currículos</h4>
                        <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                            Pule a parte de procurar vagas! Envie seu PDF diretamente para ser rasgado ao meio e descartado no abismo corporativo.
                        </p>
                    </div>
                    <button onclick="triggerTearAnimation(() => showLimboConfirmation(), 'Enviando seu Curriculum Vitae para o Limbo...')" class="w-full py-3 bg-slate-900 hover:bg-brand-600 text-white text-xs font-bold rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i data-lucide="file-x-2" class="w-4 h-4"></i>
                        <span>Confirmar Envio para o Limbo</span>
                    </button>
                </div>
            `;
            openModal("Envio Direto pro Limbo™", html);
        }

        // =================================================================
        // CONTROLADOR DA ANIMAÇÃO DO CURRÍCULO SENDO RASGADO AO MEIO
        // =================================================================
        let isTearing = false;

        function triggerTearAnimation(onCompleteCallback, initialMessage = 'Analisando seu Curriculum Vitae...') {
            if (isTearing) return;
            isTearing = true;

            // Fecha qualquer modal aberto antes de iniciar a cena
            closeModal();

            const overlay = document.getElementById('cv-shredder-overlay');
            const stage = document.getElementById('cv-stage');
            const leftHalf = document.getElementById('cv-half-left');
            const rightHalf = document.getElementById('cv-half-right');
            const slashBeam = document.getElementById('cv-slash-beam');
            const particlesContainer = document.getElementById('cv-particles');
            const statusText = document.getElementById('shredder-status-text');

            // Reseta estados anteriores
            leftHalf.classList.remove('cv-tear-left');
            rightHalf.classList.remove('cv-tear-right');
            slashBeam.classList.add('hidden');
            slashBeam.classList.remove('slash-effect');
            particlesContainer.innerHTML = '';
            stage.classList.remove('cv-enter');

            statusText.textContent = initialMessage;

            // Exibe overlay e inicia entrada da folha inteira
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            lucide.createIcons();

            // Força reflow para reiniciar animações CSS
            void stage.offsetWidth;
            stage.classList.add('cv-enter');

            // Passo 1: Após 650ms, executa o corte serrilhado no meio + partículas de papel
            setTimeout(() => {
                statusText.textContent = '💥 RASGANDO CURRÍCULO AO MEIO...';
                slashBeam.classList.remove('hidden');
                slashBeam.classList.add('slash-effect');

                // Gera pedacinhos de papel voando do centro
                spawnPaperScraps(particlesContainer);

                // Separa e derruba as duas metades rumo ao abismo
                leftHalf.classList.add('cv-tear-left');
                rightHalf.classList.add('cv-tear-right');
            }, 650);

            // Passo 2: Após 1950ms, encerra a cena e exibe a confirmação sarcástica
            setTimeout(() => {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
                isTearing = false;

                if (typeof onCompleteCallback === 'function') {
                    onCompleteCallback();
                }
            }, 1950);
        }

        function spawnPaperScraps(container) {
            const count = 22;
            for (let i = 0; i < count; i++) {
                const scrap = document.createElement('div');
                const sizeW = Math.floor(Math.random() * 8) + 4;
                const sizeH = Math.floor(Math.random() * 10) + 5;
                const startY = Math.floor(Math.random() * 340) + 40;
                const tx = (Math.random() - 0.5) * 260;
                const ty = (Math.random() * 160) + 60;
                const rot = (Math.random() - 0.5) * 720;

                scrap.className = 'absolute bg-white shadow-sm rounded-[1px] paper-scrap';
                scrap.style.width = `${sizeW}px`;
                scrap.style.height = `${sizeH}px`;
                scrap.style.left = '50%';
                scrap.style.top = `${startY}px`;
                scrap.style.setProperty('--tx', `${tx}px`);
                scrap.style.setProperty('--ty', `${ty}px`);
                scrap.style.setProperty('--rot', `${rot}deg`);

                container.appendChild(scrap);
            }
        }

        function showLimboConfirmation() {
            const html = `
                <div class="text-center space-y-4 py-2">
                    <div class="w-14 h-14 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center mx-auto">
                        <i data-lucide="ghost" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <span class="inline-block px-2.5 py-0.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-full text-[11px] font-bold mb-2">
                            Descarte Concluído com Sucesso
                        </span>
                        <h4 class="font-display font-bold text-base text-slate-900">Seu currículo foi rasgado e devidamente ignorado!</h4>
                        <p class="text-xs text-slate-500 mt-1.5 max-w-sm mx-auto leading-relaxed">
                            As duas metades foram arquivadas no fundo do nosso <strong>Limbo Corporativo (/dev/null)</strong>. Fique tranquilo: nenhum recrutador humano jamais lerá uma única linha do que você escreveu.
                        </p>
                    </div>
                    <button onclick="closeModal(); showToast('Status atualizado: Ignorado com sucesso!')" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-colors">
                        Voltar a Procurar Mais Ilusões
                    </button>
                </div>
            `;
            openModal("Confirmação do Limbo™", html);
        }

        // Menu Mobile Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Toast Helper
        let toastTimeout;
        function showToast(message) {
            const toast = document.getElementById('toast');
            const msgEl = document.getElementById('toast-msg');
            msgEl.textContent = message;
            toast.classList.remove('hidden');
            
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.add('hidden');
            }, 3800);
        }

        // Fecha modal ao clicar fora
        document.getElementById('application-modal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // Inicialização ao carregar a página
        window.onload = function() {
            renderJobs(ghostJobs);
            lucide.createIcons();
        };
    </script>
</body>
</html>