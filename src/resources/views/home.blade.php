
<x-layout>
        <x-slot:observation >
 <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4 text-center border-b border-slate-800">
        <span class="inline-flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <strong>Status do Sistema:</strong> 14.892 currículos foram ignorados com sucesso na última hora.
        </span>
     </div>
         </x-slot:observation>
    <x-slot:heading>
        <div>
         <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
                    <a href="#vagas" class="text-brand-600 font-semibold flex items-center gap-1.5">
                        Vagas Fantasmas
                        <span class="bg-brand-100 text-brand-700 text-[10px] px-1.5 py-0.5 rounded-full font-bold">9.999+</span>
                    </a>
                    <a href="#empresas" class="hover:text-slate-900 transition-colors">Empresas que Ignoram</a>
                    <button onclick="openGuySimulator()" class="hover:text-slate-900 transition-colors flex items-center gap-1">
                        Simulador de Guy
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    </button>
                    <a href="#estatisticas" class="hover:text-slate-900 transition-colors">Estatísticas de Ghosting</a>
                    <div class="ml-40"> <x-button href="/jobs/create">Enviar Currículo Para o Limbo</x-button></div>

                </nav>

    </x-slot:heading>
 <section class="">
        <!-- Padrão decorativo sutil -->
        <div class=""></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <!-- Badge Superior -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 shadow-sm text-xs font-medium text-slate-600 mb-6 animate-float">
                <span class="flex h-2 w-2 rounded-full bg-brand-600"></span>
                <span>Líder absoluto em manter o "Banco de Talentos" aquecido desde 2018</span>
            </div>

            <!-- Título Principal -->
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight max-w-4xl mx-auto leading-[1.12]">
                Encontre a vaga perfeita para <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 via-indigo-600 to-purple-600">nunca receber um retorno</span>.
            </h1>

            <!-- Subtítulo -->
            <p class="mt-5 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                Conectamos profissionais desesperados a vagas fictícias criadas exclusivamente para cumprir meta do RH, fingir crescimento para investidores ou justificar a contratação do sobrinho do CEO.
            </p>

            <!-- Barra de Busca & Filtros -->
            <div id="vagas" class="mt-10 max-w-5xl mx-auto bg-white p-3 sm:p-4 rounded-2xl shadow-xl shadow-slate-200/70 border border-slate-200/80 text-left">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <!-- Campo Cargo / Palavra-chave -->
                    <div class="md:col-span-4 relative">
                        <label for="search-input" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1 ml-1">Cargo ou Ilusão</label>
                        <div class="relative flex items-center">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5"></i>
                            <input type="text" id="search-input" onkeyup="filterJobs()" placeholder="Ex: Ninja, Rockstar, Faz-tudo..."
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                        </div>
                    </div>

                    <!-- Filtro Localização -->
                    <div class="md:col-span-3">
                        <label for="location-filter" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1 ml-1">Modelo de Cativeiro</label>
                        <div class="relative flex items-center">
                            <i data-lucide="map-pin" class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none"></i>
                            <select id="location-filter" onchange="filterJobs()"
                                class="w-full pl-10 pr-8 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white appearance-none cursor-pointer transition-all">
                                <option value="all">Todas as modalidades</option>
                                <option value="Híbrido (100% Presencial)">Híbrido (100% Presencial)</option>
                                <option value="Remoto (Mora na Empresa)">Remoto (Mora na Empresa)</option>
                                <option value="Presencial (Faria Lima)">Presencial (Faria Lima)</option>
                                <option value="Anywhere (Fuso de Marte)">Anywhere (Fuso de Marte)</option>
                            </select>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Filtro Senioridade -->
                    <div class="md:col-span-3">
                        <label for="level-filter" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1 ml-1">Nível de Exploração</label>
                        <div class="relative flex items-center">
                            <i data-lucide="award" class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none"></i>
                            <select id="level-filter" onchange="filterJobs()"
                                class="w-full pl-10 pr-8 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white appearance-none cursor-pointer transition-all">
                                <option value="all">Todos os níveis</option>
                                <option value="Estágio (Exige Pós-Doc)">Estágio (Exige Pós-Doc)</option>
                                <option value="Júnior com 10 anos de exp.">Júnior com 10 anos de exp.</option>
                                <option value="Pleno (Salário de Estágio)">Pleno (Salário de Estágio)</option>
                                <option value="Sênior (Acumula 4 setores)">Sênior (Acumula 4 setores)</option>
                            </select>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Botão Buscar -->
                    <div class="md:col-span-2 flex items-end">
                        <button onclick="filterJobs()" class="w-full py-2.5 px-4 bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl transition-all shadow-md shadow-brand-600/20 flex items-center justify-center gap-2 active:scale-95">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>Perder Tempo</span>
                        </button>
                    </div>
                </div>

                <!-- Tags de Filtro Rápido -->
                <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-slate-400 font-medium mr-1">Filtros rápidos:</span>
                    <button onclick="quickTag('all')" class="tag-pill active px-3 py-1 rounded-full bg-brand-600 text-white font-medium transition-all">Todas</button>
                    <button onclick="quickTag('Vaga Congelada')" class="tag-pill px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition-all">❄️ Vaga Congelada</button>
                    <button onclick="quickTag('Sobrinho já contratado')" class="tag-pill px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition-all"> nepotismo Sobrinho já contratado</button>
                    <button onclick="quickTag('Apenas Coleta de Dados')" class="tag-pill px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition-all">📊 Apenas Coleta de Dados</button>
                    <button onclick="quickTag('Processo de 14 Etapas')" class="tag-pill px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition-all">⏳ Processo de 14 Etapas</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Conteúdo Principal: Lista de Vagas + Sidebar -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex-grow w-full">
        <div class="flex flex-col lg:flex-row gap-8">

            <!-- Coluna Principal: Feed de Vagas Fantasmas -->
            <div class="lg:w-2/3 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2">
                    <div>
                        <h2 class="font-display text-xl font-bold text-slate-900 flex items-center gap-2">
                            Vagas em Destaque (Nunca Preenchidas)
                        </h2>
                        <p id="results-counter" class="text-xs text-slate-500 mt-0.5">Mostrando 6 vagas fantasmas altamente improváveis</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span>Ordenar por:</span>
                        <select id="sort-select" onchange="filterJobs()" class="bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 font-medium text-slate-700 focus:outline-none">
                            <option value="ghost">Maior chance de Ghosting</option>
                            <option value="steps">Mais etapas inúteis</option>
                            <option value="repost">Mais repostadas desde 2021</option>
                        </select>
                    </div>
                </div>

              <div id="jobs-container" class="space-y-4">
    @foreach ($jobs ?? [] as $job)
        @php
            $logo = trim((string) ($job->logo ?? ''));
            $isDefault = $logo === '' || $logo === 'default' || $logo === 'logos/default.png';
            $isStoredLogo = ! $isDefault && str_starts_with($logo, 'logos/');
            $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr((string) ($job->company ?? 'V'), 0, 1));
        @endphp

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl {{ $job->logoBg }} font-display font-extrabold text-xl flex items-center justify-center shrink-0 shadow-inner overflow-hidden">
                        @if ($isStoredLogo)
                            <img src="{{ asset('storage/' . $logo) }}" alt="{{ $job->company }}" class="w-full h-full object-cover">
                        @elseif ($isDefault)
                            <span>{{ $initials }}</span>
                        @else
                            {{ $logo }}
                        @endif
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold text-slate-500">{{ $job->company }}</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-[11px] text-rose-600 font-medium flex items-center gap-1">
                                <i data-lucide="repeat" class="w-3 h-3"></i> {{ $job->postedAt }}
                            </span>
                        </div>

                        <h3 class="font-display font-bold text-base text-slate-900 mt-1">
                            {{ $job->title }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

                <!-- Estado Vazio (Caso o filtro não encontre nada) -->
                <div id="empty-state" class="hidden bg-white rounded-2xl border border-slate-200 p-10 text-center">
                    <div class="w-14 h-14 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                        <i data-lucide="search-x" class="w-7 h-7"></i>
                    </div>
                    <h3 class="font-display font-bold text-lg text-slate-900">Nenhuma vaga falsa encontrada com esses filtros</h3>
                    <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Parabéns! Você procurou algo tão específico que nem nosso RH fictício teve coragem de inventar.</p>
                    <button onclick="resetFilters()" class="mt-4 px-4 py-2 bg-brand-600 text-white text-sm font-semibold rounded-xl hover:bg-brand-700 transition-colors">
                        Limpar Filtros e Voltar a Sofrer
                    </button>
                </div>
            </div>

            <!-- Barra Lateral (Sidebar Corporativa) -->
            <aside class="lg:w-1/3 space-y-6">

                <!-- Card Simulador de Guy / Teste de Perfil -->
                <div class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-28 h-28 bg-brand-500/20 rounded-full blur-2xl"></div>
                    <div class="flex items-center gap-2 text-brand-300 text-xs font-bold uppercase tracking-wider mb-2">
                        <i data-lucide="cpu" class="w-4 h-4"></i>
                        <span>Inteligência Artificial do RH</span>
                    </div>
                    <h3 class="font-display text-lg font-bold leading-snug">Teste de Fit Cultural & Mapa Astral Corporativo</h3>
                    <p class="text-slate-300 text-xs mt-2 leading-relaxed">
                        Responda 48 perguntas sobre qual animal você seria em uma reunião de alinhamento para ser reprovado automaticamente em 0.3 segundos.
                    </p>
                    <button onclick="openGuySimulator()" class="mt-4 w-full py-2.5 px-4 bg-white text-slate-900 hover:bg-brand-50 font-bold text-xs rounded-xl transition-all flex items-center justify-center gap-2 shadow-sm">
                        <span>Iniciar Simulador de Reprovação</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </button>
                </div>

                <!-- Ranking: Empresas que Mais Ignoram -->
                <div id="empresas" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-display font-bold text-base text-slate-900 flex items-center gap-2">
                            <i data-lucide="trophy" class="w-4 h-4 text-amber-500"></i>
                            Top Empresas Fantasmas
                        </h3>
                        <span class="text-[11px] font-semibold text-slate-400">Selo GPTW*</span>
                    </div>
                    <p class="text-[11px] text-slate-400 -mt-3 mb-4">*Great Place To Wait (Ótimo Lugar para Esperar)</p>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-rose-100 text-rose-700 font-bold flex items-center justify-center text-sm">G</div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">Guyverso Tech S.A.</p>
                                    <p class="text-[11px] text-slate-500">Tempo médio de resposta: Nunca</p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-rose-600 bg-rose-50 px-2 py-1 rounded-md">100% Ghost</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-sm">S</div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">Sinergia Disruptiva Ltda</p>
                                    <p class="text-[11px] text-slate-500">412 vagas abertas desde 2020</p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-amber-600 bg-amber-50 px-2 py-1 rounded-md">99.9% Ghost</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-sm">F</div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">Família & Negócios Holding</p>
                                    <p class="text-[11px] text-slate-500">100% dos cargos para parentes</p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-slate-600 bg-slate-200/70 px-2 py-1 rounded-md">99.4% Ghost</span>
                        </div>
                    </div>
                </div>

                <!-- Dica do Especialista de LinkedIn -->
                <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-5">
                    <div class="flex items-start gap-3">
                        <div class="p-2 bg-amber-100 text-amber-700 rounded-lg shrink-0 mt-0.5">
                            <i data-lucide="lightbulb" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-amber-800">Dica de Ouro do Top Voice</h4>
                            <p class="text-xs text-amber-900/80 mt-1 leading-relaxed italic">
                                "Não existe vaga congelada, existe candidato com mindset pouco resiliente. Já tentou trabalhar de graça por 6 meses para provar seu valor?"
                            </p>
                            <p class="text-[11px] font-semibold text-amber-700 mt-2">— Enzo Valentim, CEO de Eu Mesmo</p>
                        </div>
                    </div>
                </div>

            </aside>
        </div>
    </main>

    <!-- Seção de Estatísticas Absurdas -->
    <section id="estatisticas" class="bg-white/30  rounded-xl  py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Transparência Radical</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Números que comprovam nossa ineficiência</h2>
                <p class="text-sm text-slate-500 mt-2">Métricas auditadas pelo Instituto Tirei Do Ku (ITDK) no último trimestre.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat 1 -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 text-center hover:border-brand-300 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-600 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="ghost" class="w-6 h-6"></i>
                    </div>
                    <div class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">99.8%</div>
                    <div class="text-sm font-bold text-slate-700 mt-1">Taxa de Ghosting</div>
                    <p class="text-xs text-slate-500 mt-1.5">Os outros 0.2% são e-mails de erro no servidor.</p>
                </div>

                <!-- Stat 2 -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 text-center hover:border-brand-300 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="clock" class="w-6 h-6"></i>
                    </div>
                    <div class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">42 Dias</div>
                    <div class="text-sm font-bold text-slate-700 mt-1">Média para Rejeição</div>
                    <p class="text-xs text-slate-500 mt-1.5">Enviada sempre num domingo às 03:14 da manhã.</p>
                </div>

                <!-- Stat 3 -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 text-center hover:border-brand-300 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="trash-2" class="w-6 h-6"></i>
                    </div>
                    <div class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">1.2M</div>
                    <div class="text-sm font-bold text-slate-700 mt-1">CVs no /dev/null</div>
                    <p class="text-xs text-slate-500 mt-1.5">Convertidos diretamente em energia térmica.</p>
                </div>

                <!-- Stat 4 -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 text-center hover:border-brand-300 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="file-spreadsheet" class="w-6 h-6"></i>
                    </div>
                    <div class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">100%</div>
                    <div class="text-sm font-bold text-slate-700 mt-1">Redigitação Manual</div>
                    <p class="text-xs text-slate-500 mt-1.5">Anexe seu PDF e depois digite tudo de novo nos campos.</p>
                </div>
            </div>
        </div>
    </section>


</x-layout>

    <!-- Rodapé Completo -->
    <footer class="bg-slate-950 text-slate-400 pt-14 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-10 border-b border-slate-800/80">
                <!-- Coluna Marca -->
                <div class="md:col-span-1">
                    <div class="flex items-center gap-2 text-white mb-3">
                        <i data-lucide="ghost" class="w-6 h-6 text-brand-500"></i>
                        <span class="font-display font-extrabold text-lg">VagaFantasma</span>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-400">
                        A maior plataforma de frustração profissional da América Latina. Transformando ansiedade em dados para planilhas de BI desde 2018.
                    </p>
                </div>

                <!-- Links 1 -->
                <div>
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Para Candidatos</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#vagas" class="hover:text-white transition-colors">Vagas Expiradas em 2022</a></li>
                        <li><button onclick="openGuySimulator()" class="hover:text-white transition-colors">Teste de Personalidade Pseudocientífico</button></li>
                        <li><button onclick="openLimboUpload()" class="hover:text-white transition-colors">Redigitar Currículo pela 40ª vez</button></li>
                        <li><a href="#estatisticas" class="hover:text-white transition-colors">Calculadora de Ansiedade</a></li>
                    </ul>
                </div>

                <!-- Links 2 -->
                <div>
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Para Empresas</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#" onclick="showToast('Recurso exclusivo para empresas que não pretendem contratar ninguém.'); return false;" class="hover:text-white transition-colors">Publicar Vaga Fake Grátis</a></li>
                        <li><a href="#" onclick="showToast('Pacote de 500 e-mails automáticos de \"Seguimos com outro perfil\" ativado!'); return false;" class="hover:text-white transition-colors">Gerador de Feedback Genérico</a></li>
                        <li><a href="#" onclick="showToast('Modo \"Dono da Empresa\" ativado: todos os benefícios viraram salário.'); return false;" class="hover:text-white transition-colors">Ocultar Faixa Salarial</a></li>
                    </ul>
                </div>

                <!-- Aviso Legal Humorístico -->
                <div>
                    <h4 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Aviso Legal & LGPD</h4>
                    <p class="text-[11px] leading-relaxed text-slate-500">
                        Ao navegar neste site, você concorda em ceder seus dados para receber ligações de telemarketing e propostas de pirâmide financeira. Nenhuma vaga aqui é real (infelizmente, bem parecidas com as de verdade).
                    </p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <p>© 2026 VagaFantasma S.A. — Todos os direitos reservados (e nenhum candidato contratado).</p>
                <p class="flex items-center gap-1">
                    Feito com <span class="text-rose-500">☕</span> e lágrimas de candidatos em busca de um "Olá, tudo bem?".
                </p>
            </div>
        </div>
    </footer>
