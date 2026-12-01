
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
                    <button onclick="openGupySimulator()" class="hover:text-slate-900 transition-colors flex items-center gap-1">
                        Simulador de Gupy
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    </button>
                    <a href="#estatisticas" class="hover:text-slate-900 transition-colors">Estatísticas de Ghosting</a>
                    <div class="ml-40"> <x-button href="/jobs/create">Enviar Currículo Para o Limbo</x-button></div>

                </nav>
     
    </x-slot:heading>


</x-layout>
