<x-app-layout>
    <div class="space-y-6">
        <div class="mb-6">
            <h1 class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-2">Gestión de Procesos</h1>
            <p class="text-[16px] text-[rgba(0,0,0,0.6)]">Administra y supervisa todos los procesos activos</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-[0_2px_4px_rgba(0,0,0,0.1)] mb-6">
            <form method="GET" action="{{ route('processes.active') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[rgba(0,0,0,0.6)] pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar procesos..." 
                           class="w-full pl-12 pr-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-[#F5F5F5] text-[15px] text-[rgba(0,0,0,0.87)] focus:border-[#1976D2] focus:ring-0 transition-all">
                </div>

                <div class="flex gap-3 flex-wrap md:flex-nowrap">
                    <select name="area_id" onchange="this.form.submit()" class="px-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-white text-[15px] focus:border-[#1976D2] focus:ring-0 min-w-[180px]">
                        <option value="">Todas las áreas</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>

                    <select name="year" onchange="this.form.submit()" class="px-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-white text-[15px] focus:border-[#1976D2] focus:ring-0 min-w-[150px]">
                        <option value="">Todos los años</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>

                    <a href="{{ route('processes.create') }}" class="bg-[#1976D2] hover:bg-[#1565C0] text-white px-6 py-3 rounded-lg font-medium transition-colors shadow-[0_2px_4px_rgba(0,0,0,0.1)] flex items-center justify-center whitespace-nowrap">
                        Crear Proceso
                    </a>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($processes as $process)
            <div class="bg-white rounded-lg shadow-[0_2px_4px_rgba(0,0,0,0.1)] hover:shadow-[0_6px_12px_rgba(0,0,0,0.15)] transition-all duration-200 overflow-hidden flex flex-col h-full">
                <div class="p-6 flex-1">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-[18px] font-normal text-[rgba(0,0,0,0.87)] mb-1 line-clamp-1" title="{{ $process->name }}">{{ $process->name }}</h3>
                            <p class="text-[14px] text-[rgba(0,0,0,0.6)]">{{ $process->area->name }} • {{ $process->start_date->format('Y') }}</p>
                        </div>
                        @php
                            $status = match($process->status) {
                                'open' => ['bg' => '#4CAF50', 'text' => '#FFF', 'label' => 'Activo'],
                                'warning' => ['bg' => '#FF9800', 'text' => '#FFF', 'label' => 'Por vencer'],
                                'in_progress' => ['bg' => '#1976D2', 'text' => '#FFF', 'label' => 'En Proceso'],
                                default => ['bg' => '#F44336', 'text' => '#FFF', 'label' => 'Inactivo']
                            };
                        @endphp
                        <span class="inline-flex items-center justify-center rounded-full px-3 py-1 text-sm font-medium" style="background-color: {{ $status['bg'] }}; color: {{ $status['text'] }};">
                            {{ $status['label'] }}
                        </span>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[rgba(0,0,0,0.6)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-[14px] text-[rgba(0,0,0,0.6)]">{{ $process->start_date->format('d/m/Y') }} - {{ $process->end_date->format('d/m/Y') }}</span>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[rgba(0,0,0,0.6)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span class="text-[14px] text-[rgba(0,0,0,0.87)] font-medium">{{ $process->assigned_institutions }}/{{ $process->total_institutions }} instituciones</span>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[13px] text-[rgba(0,0,0,0.6)]">Progreso</span>
                                <span class="text-[13px] text-[rgba(0,0,0,0.87)] font-medium">{{ $process->progress }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-[#F5F5F5] overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-300" style="width: {{ $process->progress }}%; background-color: {{ $process->progress == 100 ? '#4CAF50' : '#1976D2' }}"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 p-4 border-t border-[rgba(0,0,0,0.12)]">
                    <a href="{{ route('processes.edit', $process) }}" class="flex-1 inline-flex items-center justify-center px-4 py-2 border-2 border-[#1976D2] rounded-lg text-[#1976D2] hover:bg-[#E3F2FD] transition-colors text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg> Ver
                    </a>
                    <a href="{{ route('processes.edit', $process) }}" class="p-2 text-[#1976D2] hover:bg-[#E3F2FD] rounded-lg transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></a>
                    <form method="POST" action="{{ route('processes.destroy', $process) }}" onsubmit="return confirm('¿Eliminar proceso?');" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-2 text-[#F44336] hover:bg-[#FFEBEE] rounded-lg transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 bg-white rounded-lg border border-dashed border-gray-300">
                <p class="text-[16px] text-[rgba(0,0,0,0.6)]">No hay procesos activos.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $processes->links() }}</div>
    </div>
</x-app-layout>