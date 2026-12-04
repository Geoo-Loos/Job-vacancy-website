<x-layout>
    <x-slot:observation>
        <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4 text-center border-b border-slate-800">
            <span class="inline-flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                <strong>Aviso do Sistema:</strong> Mesmo que você anexe seu PDF, exigiremos que digite tudo novamente abaixo.
            </span>
        </div>
    </x-slot:observation>

    <x-slot:heading>
        <div class="flex flex-wrap items-center justify-between gap-4 w-full">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-900 via-brand-600 to-indigo-700 flex items-center justify-center shadow-md shadow-brand-600/20 overflow-hidden">
                    <img src="{{ asset('images/favicon02.png') }}" alt="VagaFantasma" class="w-6 h-6 object-contain">
                </div>
                <div>
                    <span class="font-display font-extrabold text-lg tracking-tight text-slate-900 leading-none block">
                        Vaga<span class="text-brand-600">Fantasma</span>
                    </span>
                    <span class="text-[10px] font-medium text-slate-400 uppercase tracking-widest">
                        Ficha de Ilusão Profissional
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full">
                    <i data-lucide="shield-off" class="w-3.5 h-3.5 text-rose-500"></i>
                    LGPD: Seus dados serão vendidos
                </span>
                <button type="button" onclick="fillSatiricalPreset()" class="text-xs font-bold text-brand-600 hover:text-brand-700 bg-brand-50 hover:bg-brand-100 px-3.5 py-2 rounded-xl transition-colors flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>Auto-Preencher Desespero</span>
                </button>
            </div>
        </div>
    </x-slot:heading>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- COLUNA DO FORMULÁRIO (7 colunas) -->
        <form method="POST" action="/jobs" id="satirical-cv-form" class="lg:col-span-7 space-y-6">
            @csrf

            <!-- Bloco 0: Upload Inútil de PDF -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-display font-bold text-base text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-slate-900 text-white text-xs flex items-center justify-center">0</span>
                        Anexe seu Currículo em PDF
                    </h2>
                    <span class="text-[11px] font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md">100% Ignorado</span>
                </div>

                <div id="fake-dropzone" onclick="simulatePdfUpload()" class="border-2 border-dashed border-slate-300 hover:border-brand-500 bg-slate-50 hover:bg-indigo-50/40 rounded-xl p-6 text-center cursor-pointer transition-all group">
                    <div class="w-11 h-11 rounded-full bg-white shadow-sm border border-slate-200 flex items-center justify-center mx-auto mb-2.5 text-slate-400 group-hover:text-brand-600 transition-colors">
                        <i data-lucide="upload-cloud" class="w-5 h-5"></i>
                    </div>
                    <p id="upload-status-title" class="text-xs font-bold text-slate-700">Clique para anexar seu PDF perfeitamente diagramado</p>
                    <p id="upload-status-sub" class="text-[11px] text-slate-400 mt-1">Nosso sistema vai ignorar o arquivo e pedir para você digitar tudo logo abaixo.</p>
                </div>
            </div>

            <!-- Bloco 1: Identidade & Desespero -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h2 class="font-display font-bold text-base text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="w-6 h-6 rounded-lg bg-brand-600 text-white text-xs flex items-center justify-center">1</span>
                    Dados Pessoais & Disponibilidade Emocional
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 mb-1">Nome Completo (como consta nos boletos) *</label>
                        <input type="text" name="name" id="name" oninput="updatePreview()" required placeholder="Ex: João da Silva Cansado"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                    </div>
                    <div>
                        <label for="role" class="block text-xs font-bold text-slate-700 mb-1">Cargo Pretendido (Buzzword) *</label>
                        <input type="text" name="role" id="role" oninput="updatePreview()" required placeholder="Ex: Ninja Full-Stack Rockstar"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="zodiac" class="block text-xs font-bold text-slate-700 mb-1">Signo & Ascendente (Eliminatório) *</label>
                        <select name="zodiac" id="zodiac" onchange="updatePreview()" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                            <option value="Capricórnio (Workaholic Nato)">Capricórnio (Workaholic Nato)</option>
                            <option value="Áries (Responde e-mail com passivo-agressividade)">Áries (Passivo-agressivo no Slack)</option>
                            <option value="Peixes (Chora no banheiro do escritório)">Peixes (Chora no banheiro da firma)</option>
                            <option value="Gêmeos (Acumula 2 cargos pelo preço de 0.5)">Gêmeos (Acumula 2 cargos)</option>
                            <option value="Virgem (Revisa planilha às 23h de sábado)">Virgem (Revisa planilha sábado 23h)</option>
                        </select>
                    </div>
                    <div>
                        <label for="salary" class="block text-xs font-bold text-slate-700 mb-1">Pretensão Salarial *</label>
                        <select name="salary" id="salary" onchange="updatePreview()" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                            <option value="Salário Emocional + Elogios">Salário Emocional + Elogios</option>
                            <option value="R$ 1.412,00 PJ (Sem férias nem 13º)">R$ 1.412,00 PJ (Sem férias nem 13º)</option>
                            <option value="Pago para trabalhar pela experiência">Pago para trabalhar pela experiência</option>
                            <option value="A Combinar (Aceito qualquer migalha)">A Combinar (Aceito qualquer migalha)</option>
                        </select>
                    </div>
                </div>

                <!-- Slider de Resiliência -->
                <div class="pt-2">
                    <div class="flex justify-between items-center mb-1.5">
                        <label for="resilience" class="text-xs font-bold text-slate-700">Nível de Resiliência a Reuniões Inúteis:</label>
                        <span id="resilience-label" class="text-xs font-extrabold text-brand-600 bg-brand-50 px-2.5 py-0.5 rounded-full">85% — Aguento 4h de Daily</span>
                    </div>
                    <input type="range" name="resilience" id="resilience" min="0" max="100" value="85" oninput="updateResilience(this.value)"
                        class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer">
                    <div class="flex justify-between text-[10px] text-slate-400 mt-1">
                        <span>0% (Mando e-mail)</span>
                        <span>50% (Câmera desligada)</span>
                        <span>100% (Aplaudo o CEO)</span>
                    </div>
                </div>
            </div>

            <!-- Bloco 2: Experiência & Acúmulo de Função -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h2 class="font-display font-bold text-base text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="w-6 h-6 rounded-lg bg-brand-600 text-white text-xs flex items-center justify-center">2</span>
                    Histórico de Exploração & Trauma Corporativo
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="company" class="block text-xs font-bold text-slate-700 mb-1">Última Empresa Tóxica *</label>
                        <input type="text" name="company" id="company" oninput="updatePreview()" required placeholder="Ex: Família & Negócios Holding S.A."
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                    </div>
                    <div>
                        <label for="exp-years" class="block text-xs font-bold text-slate-700 mb-1">Tempo de Experiência (para vaga Júnior) *</label>
                        <select name="exp_years" id="exp-years" onchange="updatePreview()" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                            <option value="12 anos (Ainda considerado Júnior)">12 anos (Ainda considerado Júnior)</option>
                            <option value="8 anos + Pós-Doc (Apto para Estágio)">8 anos + Pós-Doc (Apto para Estágio)</option>
                            <option value="25 anos em React (Criado em 2013)">25 anos em React (Criado em 2013)</option>
                            <option value="Nasci programando em COBOL">Nasci programando em COBOL</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="bio" class="block text-xs font-bold text-slate-700 mb-1">Descreva suas conquistas (use palavras como "Sinergia" e "Disruptivo") *</label>
                    <textarea name="bio" id="bio" rows="3" oninput="updatePreview()" required placeholder="Ex: Reduzi em 40% o tempo de café da equipe entregando projetos impossíveis de madrugada enquanto vestia a camisa da empresa..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all"></textarea>
                </div>

                <!-- Checkboxes de Habilidades Absurdas -->
                <div>
                    <span class="block text-xs font-bold text-slate-700 mb-2">Habilidades Comprovadas (Marque todas):</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-slate-100 cursor-pointer">
                            <input type="checkbox" name="skills[]" value="Sorrir em reunião sexta às 18h50" checked onchange="updatePreview()" class="skill-checkbox rounded text-brand-600 focus:ring-brand-500">
                            <span>Sorrir em call sexta às 18h50</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-slate-100 cursor-pointer">
                            <input type="checkbox" name="skills[]" value="Inglês fluente para ler memes" checked onchange="updatePreview()" class="skill-checkbox rounded text-brand-600 focus:ring-brand-500">
                            <span>Inglês fluente (para ler memes)</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-slate-100 cursor-pointer">
                            <input type="checkbox" name="skills[]" value="Consertar impressora Wi-Fi" onchange="updatePreview()" class="skill-checkbox rounded text-brand-600 focus:ring-brand-500">
                            <span>Consertar impressora Wi-Fi do RH</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-slate-100 cursor-pointer">
                            <input type="checkbox" name="skills[]" value="Fingir que entendeu o OKR" checked onchange="updatePreview()" class="skill-checkbox rounded text-brand-600 focus:ring-brand-500">
                            <span>Fingir que entendeu os OKRs</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Bloco 3: Perguntas de Fit Cultural -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h2 class="font-display font-bold text-base text-slate-900 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="w-6 h-6 rounded-lg bg-brand-600 text-white text-xs flex items-center justify-center">3</span>
                    Teste Pseudocientífico de Fit Cultural
                </h2>

                <div>
                    <label for="furniture" class="block text-xs font-bold text-slate-700 mb-1">Se você fosse um móvel do escritório, qual seria e por quê?</label>
                    <select name="furniture" id="furniture" onchange="updatePreview()" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                        <option value="Cadeira ergonômica quebrada (suporto qualquer peso)">Uma cadeira ergonômica quebrada (suporto qualquer peso)</option>
                        <option value="Cafeteira expresso (trabalho sob alta pressão)">Uma cafeteira expresso (trabalho sob alta pressão)</option>
                        <option value="Planta de plástico (não preciso de água nem aumento)">Uma planta de plástico (não preciso de água nem aumento)</option>
                    </select>
                </div>

                <div class="pt-1">
                    <label class="flex items-start gap-2.5 text-xs text-slate-600 cursor-pointer">
                        <input type="checkbox" name="terms" required checked class="mt-0.5 rounded text-brand-600 focus:ring-brand-500">
                        <span>Declaro estar ciente de que este cadastro será armazenado no <strong>/dev/null</strong> e receberei um e-mail automático de reprovação num domingo às 03:14 da manhã.</span>
                    </label>
                </div>
            </div>

            <!-- Botões de Ação -->
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="button" onclick="resetForm()" class="px-5 py-3.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold transition-colors">
                    Limpar Tudo e Recomeçar
                </button>
                <button type="submit" class="flex-1 px-6 py-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-lg shadow-brand-600/25 transition-all flex items-center justify-center gap-2 active:scale-95">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Finalizar Cadastro e Receber Ghosting</span>
                </button>
            </div>
        </form>

        <!-- COLUNA DE PREVIEW EM TEMPO REAL DO CURRÍCULO (5 colunas) -->
        <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Prévia do Seu Currículo (Tempo Real)
                </span>
                <span class="text-[11px] font-semibold text-slate-500">Pronto para ser ignorado</span>
            </div>

            <!-- Folha de Currículo Visual -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl shadow-slate-200/70 p-6 sm:p-7 relative overflow-hidden">
                <!-- Carimbo Diagonal Translúcido -->
                <div class="absolute top-6 -right-9 rotate-45 bg-rose-500/10 border border-rose-500/30 text-rose-600 text-[10px] font-extrabold uppercase tracking-widest px-10 py-1 pointer-events-none">
                    Banco de Talentos
                </div>

                <!-- Cabeçalho do CV -->
                <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-600 to-indigo-800 text-white font-display font-extrabold text-xl flex items-center justify-center shrink-0 shadow-md">
                        <span id="prev-initials">JC</span>
                    </div>
                    <div class="min-w-0">
                        <h3 id="prev-name" class="font-display font-extrabold text-lg text-slate-900 truncate">
                            João da Silva Cansado
                        </h3>
                        <p id="prev-role" class="text-xs font-bold text-brand-600 truncate">
                            Ninja Full-Stack Rockstar
                        </p>
                        <p id="prev-zodiac" class="text-[11px] text-slate-400 mt-0.5 truncate">
                            ✨ Capricórnio (Workaholic Nato)
                        </p>
                    </div>
                </div>

                <!-- Resumo / Bio -->
                <div class="mt-4">
                    <h4 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Resumo Corporativo</h4>
                    <p id="prev-bio" class="text-xs text-slate-600 mt-1 leading-relaxed italic">
                        "Profissional altamente resiliente, pronto para vestir a camisa da empresa e aceitar desafios impossíveis sem aumento salarial."
                    </p>
                </div>

                <!-- Experiência -->
                <div class="mt-4 bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                    <h4 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 mb-1.5">Experiência Recente</h4>
                    <div class="text-xs font-bold text-slate-800" id="prev-company">Família & Negócios Holding S.A.</div>
                    <div class="text-[11px] text-slate-500 mt-0.5" id="prev-exp-years">12 anos (Ainda considerado Júnior)</div>
                </div>

                <!-- Habilidades -->
                <div class="mt-4">
                    <h4 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 mb-2">Competências & Fit Cultural</h4>
                    <div id="prev-skills" class="flex flex-wrap gap-1.5">
                        <!-- Tags geradas via JS -->
                    </div>
                </div>

                <!-- Metadados Finais -->
                <div class="mt-5 pt-4 border-t border-slate-100 space-y-2 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-400">Pretensão:</span>
                        <span id="prev-salary" class="font-bold text-emerald-700 text-right">Salário Emocional + Elogios</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-400">Móvel Espiritual:</span>
                        <span id="prev-furniture" class="font-medium text-slate-700 text-right max-w-[200px] truncate">Cadeira ergonômica quebrada</span>
                    </div>
                    <div class="flex justify-between items-center pt-1">
                        <span class="text-slate-400">Índice de Resiliência:</span>
                        <span id="prev-resilience" class="font-extrabold text-brand-600">85%</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Modal de Confirmação Satírica ao Enviar -->
    <div id="result-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/75 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden p-6 text-center space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto">
                <i data-lucide="ghost" class="w-9 h-9"></i>
            </div>
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-rose-50 text-rose-700 text-[11px] font-bold border border-rose-200 mb-2">
                    Status: Reprovado Automaticamente
                </span>
                <h3 class="font-display text-xl font-extrabold text-slate-900">
                    Parabéns, <span id="modal-candidate-name">Candidato</span>!
                </h3>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                    Seu perfil foi analisado em <strong>0.004 segundos</strong> pela nossa IA e descartado com sucesso! O sobrinho do diretor já assumiu a vaga, mas guardaremos seus dados para enviar spam pelos próximos 50 anos.
                </p>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-[11px] text-slate-500 text-left space-y-1">
                <div><strong>Protocolo do Limbo:</strong> #GHOST-2026-8891</div>
                <div><strong>Previsão de Retorno Humano:</strong> 31 de Fevereiro de 2099</div>
            </div>
            <button type="button" onclick="closeResultModal()" class="w-full py-3 bg-slate-900 hover:bg-brand-600 text-white text-xs font-bold rounded-xl transition-colors">
                Agradecer pela Experiência no LinkedIn
            </button>
        </div>
    </div>
</x-layout>

    <script>
        // Simula upload de PDF que é imediatamente descartado
        function simulatePdfUpload() {
            const titleEl = document.getElementById('upload-status-title');
            const subEl = document.getElementById('upload-status-sub');
            const zone = document.getElementById('fake-dropzone');

            titleEl.textContent = "⏳ Lendo currículo_final_revisado_v12.pdf...";
            subEl.textContent = "Extraindo informações para bagunçar todos os campos...";

            setTimeout(() => {
                zone.classList.remove('border-slate-300', 'bg-slate-50');
                zone.classList.add('border-rose-300', 'bg-rose-50/40');
                titleEl.innerHTML = `<span class="text-rose-600">❌ Erro proposital ao importar PDF!</span>`;
                subEl.textContent = "Arquivo descartado com sucesso. Por favor, redigite tudo manualmente abaixo.";
            }, 800);
        }

        // Atualiza texto do slider de resiliência
        function updateResilience(val) {
            const label = document.getElementById('resilience-label');
            let desc = "Aguento 4h de Daily";
            if (val < 30) desc = "Peço demissão no primeiro 'Bom dia'";
            else if (val < 60) desc = "Mudo meu status para 'Ausente'";
            else if (val < 90) desc = "Aguento 4h de Daily sem piscar";
            else desc = "Tatuei o logo da empresa no braço";

            label.textContent = `${val}% — ${desc}`;
            document.getElementById('prev-resilience').textContent = `${val}%`;
        }

        // Atualiza a prévia do currículo em tempo real
        function updatePreview() {
            const name = document.getElementById('name').value.trim() ||  @json(auth()->user()?->name ?? 'Enzo Gabriel')+" da Silva Cansado";
            const role = document.getElementById('role').value.trim() || "Ninja Full-Stack Rockstar";
            const zodiac = document.getElementById('zodiac').value;
            const salary = document.getElementById('salary').value;
            const company = document.getElementById('company').value.trim() || "Família & Negócios Holding S.A.";
            const expYears = document.getElementById('exp-years').value;
            const bio = document.getElementById('bio').value.trim() || "Profissional altamente resiliente, pronto para vestir a camisa da empresa e aceitar desafios impossíveis sem aumento salarial.";
            const furniture = document.getElementById('furniture').value.split('(')[0].trim();

            // Iniciais
            const parts = name.split(' ').filter(Boolean);
            const initials = parts.length > 1
                ? (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
                : name.slice(0, 2).toUpperCase();

            document.getElementById('prev-initials').textContent = initials || "VF";
            document.getElementById('prev-name').textContent = name;
            document.getElementById('prev-role').textContent = role;
            document.getElementById('prev-zodiac').textContent = `✨ ${zodiac}`;
            document.getElementById('prev-salary').textContent = salary;
            document.getElementById('prev-company').textContent = company;
            document.getElementById('prev-exp-years').textContent = expYears;
            document.getElementById('prev-bio').textContent = `"${bio}"`;
            document.getElementById('prev-furniture').textContent = furniture;

            // Skills selecionadas
            const skillsContainer = document.getElementById('prev-skills');
            const checkedBoxes = document.querySelectorAll('.skill-checkbox:checked');
            skillsContainer.innerHTML = '';

            if (checkedBoxes.length === 0) {
                skillsContainer.innerHTML = `<span class="text-[11px] text-slate-400 italic">Nenhuma habilidade marcada (perfil ideal para gerência)</span>`;
            } else {
                checkedBoxes.forEach(cb => {
                    const badge = document.createElement('span');
                    badge.className = 'px-2.5 py-1 rounded-lg bg-indigo-50 text-brand-700 border border-indigo-100 text-[11px] font-semibold';
                    badge.textContent = cb.value;
                    skillsContainer.appendChild(badge);
                });
            }
        }

        // Preenche automaticamente com uma sátira pronta
        function fillSatiricalPreset() {
            document.getElementById('name').value = @json(auth()->user()?->first_name ?? 'Enzo Gabriel')+" Burnout da Silva";
            document.getElementById('role').value = "Estagiário Sênior Full-Cycle Evangelist";
            document.getElementById('company').value = "Startup Unicórnio Sem Lucro Ltda";
            document.getElementById('bio').value = "Transformei café frio em planilhas de KPI que ninguém lê. Disponível 24/7 no WhatsApp corporativo e especialista em ouvir 'somos uma família' antes de cortes de verba.";
            document.getElementById('resilience').value = 98;
            updateResilience(98);
            document.querySelectorAll('.skill-checkbox').forEach(cb => cb.checked = true);
            updatePreview();
        }

        function resetForm() {
            document.getElementById('satirical-cv-form').reset();
            updateResilience(85);
            updatePreview();
        }

        function handleFormSubmit(event) {
            event.preventDefault();
            const name = document.getElementById('name').value.trim() || "Candidato Iludido";
            document.getElementById('modal-candidate-name').textContent = name.split(' ')[0];
            const modal = document.getElementById('result-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            lucide.createIcons();
        }

        function closeResultModal() {
            const modal = document.getElementById('result-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        window.onload = function() {
            updatePreview();
            lucide.createIcons();
        };
    </script>
