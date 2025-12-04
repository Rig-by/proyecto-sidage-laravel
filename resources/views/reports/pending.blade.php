<x-app-layout>
    <div class="mb-6">
        <div class="flex items-center gap-3 mb-2">
            <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h1 class="text-[32px] font-bold text-[rgba(0,0,0,0.87)]">Informes Pendientes</h1>
        </div>
        <p class="text-[rgba(0,0,0,0.6)] text-[16px]">Gestiona los informes pendientes de entrega</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 bg-orange-50 text-orange-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase">Total Pendientes</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 bg-red-50 text-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase">Vencidos</p>
                <p class="text-2xl font-bold text-red-600">{{ $stats['overdue'] }}</p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 bg-blue-50 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase">Vencen Hoy</p>
                <p class="text-2xl font-bold text-blue-600">{{ $stats['due_today'] }}</p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0 bg-red-50 text-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase">Alta Prioridad</p>
                <p class="text-2xl font-bold text-red-600">{{ $stats['high_priority'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1 relative">
                <svg class="w-5 h-5 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Buscar por institución, proceso o responsable..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-lg border-gray-300 focus:border-[#1976D2] focus:ring-[#1976D2] bg-gray-50">
            </div>
            
            <button type="submit" class="bg-[#1976D2] text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 font-medium transition-colors">
                Filtrar
            </button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse($assignments as $report)
            @php
                // CORRECCIÓN AQUÍ: Usamos ?-> para acceso seguro, sin optional() envolviendo el resultado
                $dueDate = $report->process?->end_date; 
                
                $isOverdue = $dueDate ? $dueDate->isPast() : false;
                $daysDiff = $dueDate ? now()->diffInDays($dueDate, false) : 0;
                $daysOverdue = $isOverdue ? abs((int)$daysDiff) : 0;
                
                // Prioridad calculada
                $priority = 'Normal';
                $priorityColor = 'text-blue-600 bg-blue-50 border-blue-200';
                if ($isOverdue || ($dueDate && $daysDiff > -3 && $daysDiff <= 0)) {
                    $priority = 'Alta Prioridad';
                    $priorityColor = 'text-red-600 bg-red-50 border-red-200';
                }
            @endphp

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <div class="flex items-center gap-3 mb-1">
                                    <h3 class="text-lg font-bold text-gray-800">{{ $report->process->name ?? 'Proceso Desconocido' }}</h3>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium border {{ $priorityColor }}">
                                        {{ $priority }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500">
                                    {{ $report->process->description ?? 'Sin descripción' }} • {{ $report->institution->level ?? 'Nivel General' }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                            <div class="flex items-start gap-3">
                                <div class="mt-1 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $report->institution->name ?? 'Sin IE' }}</p>
                                    <p class="text-xs text-gray-500">{{ $report->institution->modular_code ?? '---' }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="mt-1 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $report->responsible->name ?? 'Sin Asignar' }}</p>
                                    <p class="text-xs text-gray-500">Actividad: {{ $report->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="mt-1 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">
                                        Vence: {{ $dueDate ? $dueDate->format('d/m/Y') : 'Sin fecha' }}
                                    </p>
                                    <div class="flex items-center gap-1 mt-0.5">
                                        @if($isOverdue)
                                            <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="text-xs font-bold text-red-600">{{ $daysOverdue }} días vencido</span>
                                        @else
                                            <svg class="w-3 h-3 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="text-xs font-medium text-orange-600">Pendiente</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex lg:flex-col gap-2 min-w-[120px]">
                        <button class="flex-1 lg:flex-none flex items-center justify-center gap-2 px-4 py-2 border border-[#1976D2] text-[#1976D2] rounded-lg text-sm font-medium hover:bg-blue-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Ver
                        </button>
                        <button class="flex-1 lg:flex-none flex items-center justify-center gap-2 px-4 py-2 bg-[#1976D2] text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Recordar
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-12 rounded-xl shadow-sm border border-gray-100 text-center">
                <div class="w-16 h-16 mx-auto bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">¡Todo al día!</h3>
                <p class="text-gray-500">No hay informes pendientes de revisión en este momento.</p>
            </div>
        @endforelse
    </div>

    @if($assignments->hasPages())
        <div class="mt-6">
            {{ $assignments->links() }}
        </div>
    @endif
</x-app-layout>