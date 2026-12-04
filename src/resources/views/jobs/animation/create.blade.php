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
