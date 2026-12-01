<x-layout>
     <x-slot:observation >
         <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4 text-center border-b border-slate-800">
        <span class="inline-flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            <strong>Aviso do Sistema:</strong> Mesmo que você anexe seu PDF, exigiremos que digite tudo novamente abaixo.
        </span>
    </div>
     </x-slot:observation>
    <x-slot:heading>
        <div class="flex items-center gap-3">
             <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-900 via-brand-600 to-indigo-700 flex items-center justify-center shadow-md shadow-brand-600/20">
                    <i data-lucide="ghost" class="w-6 h-6 text-white"></i>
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
    </x-slot:heading>

    <form method="POST" action="/jobs">
        @csrf

        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Create a New Job</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">We just need a handful of details from you.</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <x-form-field>
                        <x-form-label for="title">Title</x-form-label>

                        <div class="mt-2">
                            <x-form-input name="title" id="title" placeholder="CEO" />

                            <x-form-error name="title" />
                        </div>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="salary">Salary</x-form-label>

                        <div class="mt-2">
                            <x-form-input name="salary" id="salary" placeholder="$50,000 USD" />

                            <x-form-error name="salary" />
                        </div>
                    </x-form-field>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="button" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
            <x-form-button>Save</x-form-button>
        </div>
    </form>
</x-layout>
