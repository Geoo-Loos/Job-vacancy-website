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
