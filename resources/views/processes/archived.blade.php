<x-app-layout>
    <div class="space-y-6">
        <div class="mb-6 flex items-center gap-3">
            <div class="p-2 bg-[#E3F2FD] rounded-lg text-[#1976D2]">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            </div>
            <div>
                <h1 class="text-[32px] font-bold text-[rgba(0,0,0,0.87)]">Procesos Archivados</h1>
                <p class="text-[16px] text-[rgba(0,0,0,0.6)]">Procesos completados y archivados del sistema</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($processes as $process)
            <div class="bg-white rounded-lg shadow-[0_2px_4px_rgba(0,0,0,0.1)] hover:shadow-[0_6px_12px_rgba(0,0,0,0.15)] transition-all duration-200 p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <svg class="w-5 h-5 text-[rgba(0,0,0,0.6)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                            <h3 class="text-[18px] font-medium text-[rgba(0,0,0,0.87)]">{{ $process->name }}</h3>
                        </div>
                        <p class="text-[14px] text-[rgba(0,0,0,0.6)]">{{ $process->area->name }} • {{ $process->start_date->format('Y') }}</p>
                    </div>
                </div>

                <div class="bg-[#F5F5F5] p-3 rounded-lg space-y-2 mb-4">
                    <div class="flex justify-between text-[13px]">
                        <span class="text-[rgba(0,0,0,0.6)]">Archivado</span>
                        <span class="text-[rgba(0,0,0,0.87)] font-medium">{{ $process->updated_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <span class="text-[rgba(0,0,0,0.6)]">Instituciones</span>
                        <span class="text-[rgba(0,0,0,0.87)] font-medium">{{ $process->assigned_institutions }}/{{ $process->total_institutions }}</span>
                    </div>
                    <div class="flex justify-between text-[13px]">
                        <span class="text-[rgba(0,0,0,0.6)]">Completitud</span>
                        <span class="text-[#4CAF50] font-medium">100%</span>
                    </div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('processes.edit', $process) }}" class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-[#1976D2] rounded-lg text-[#1976D2] hover:bg-[#E3F2FD] transition-colors text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Restaurar
                    </a>
                    <form method="POST" action="{{ route('processes.destroy', $process) }}" onsubmit="return confirm('¿Eliminar permanentemente?');" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-4 py-2 border border-[#F44336] rounded-lg text-[#F44336] hover:bg-[#FFEBEE] transition-colors text-sm font-medium">Eliminar</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">No hay procesos archivados.</p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>