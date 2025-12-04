<x-app-layout>
    <div class="mb-8">
        <p class="text-[16px] text-[rgba(0,0,0,0.6)] mb-1">Buenos días</p>
        <h1 class="text-[32px] font-bold text-[rgba(0,0,0,0.87)]">
            Bienvenido(a): {{ Auth::user()->name }}
        </h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[rgba(0,0,0,0.6)] mb-2">Total Procesos Activos</p>
                    <p class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-2">{{ $totalActive }}</p>
                    <div class="flex items-center gap-1 text-sm font-medium text-[#4CAF50]">
                        <span>Activos actualmente</span>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-[#E3F2FD] text-[#1976D2]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[rgba(0,0,0,0.6)] mb-2">Pendientes de Revisión</p>
                    <p class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-2">{{ $pendingReports }}</p>
                    <div class="flex items-center gap-1 text-sm font-medium text-[#F44336]">
                        <span>Requieren atención</span>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-[#FFF3E0] text-[#FF9800]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[rgba(0,0,0,0.6)] mb-2">Próximos Vencimientos</p>
                    <p class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-2">{{ $upcomingDeadlinesCount }}</p>
                    <div class="flex items-center gap-1 text-sm font-medium text-[#F44336]">
                        <span>En los próximos 7 días</span>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-[#FFEBEE] text-[#F44336]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[rgba(0,0,0,0.6)] mb-2">Instituciones Asignadas</p>
                    <p class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-2">{{ $assignedInstitutions }}</p>
                    <div class="flex items-center gap-1 text-sm font-medium text-[rgba(0,0,0,0.6)]">
                        <span class="font-normal">Total activo</span>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-[#E0F2F1] text-[#26A69A]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Progreso de Procesos</h3>
                <p class="text-sm text-gray-500">Primer semestre {{ date('Y') }}</p>
            </div>
            <div class="relative h-80 w-full">
                <canvas id="progressChart"></canvas>
            </div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-1">Próximos Vencimientos</h3>
                    <p class="text-sm text-gray-500">Próximos eventos críticos</p>
                </div>
                <svg class="w-5 h-5 text-[#1976D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>

            <div class="space-y-3">
                @forelse($deadlines as $deadline)
                <div class="p-4 rounded-lg border border-gray-100 bg-gray-50 hover:shadow-sm transition-all duration-200">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <p class="text-sm font-medium text-gray-800">{{ $deadline->title }}</p>
                                @if($deadline->priority === 'error')
                                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500">{{ $deadline->institution }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            {{ $deadline->priority === 'error' ? 'bg-red-100 text-red-700' : 
                               ($deadline->priority === 'warning' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700') }}">
                            {{ $deadline->daysLeft <= 2 ? 'Urgente' : ($deadline->daysLeft <= 5 ? 'Próximo' : 'Normal') }}
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-200">
                        <p class="text-xs text-gray-500">ID: {{ $deadline->id }}</p>
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-medium {{ $deadline->priority === 'error' ? 'text-red-600' : 'text-gray-700' }}">
                                {{ $deadline->daysLeft }} días
                            </p>
                            <span class="text-xs text-gray-400">• {{ $deadline->dueDate }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-500 text-sm">
                    No hay vencimientos próximos.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Actividad Reciente</h3>
                <p class="text-sm text-gray-500">Últimas actualizaciones del sistema</p>
            </div>

            <div class="relative pl-4">
                <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gray-100"></div>
                
                <div class="space-y-6">
                    @forelse($activities as $activity)
                    <div class="relative flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center z-10 
                            {{ $activity->type === 'success' ? 'bg-green-50 text-green-600' : 'bg-blue-50 text-blue-600' }}">
                            @if($activity->type === 'success')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            @endif
                        </div>
                        <div class="flex-1 pt-1">
                            <p class="text-sm font-medium text-gray-800">{{ $activity->title }}</p>
                            <p class="mt-0.5 text-xs text-gray-500">{{ $activity->description }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <p class="text-xs text-gray-400">{{ $activity->time }}</p>
                                <span class="text-gray-300">•</span>
                                <p class="text-xs text-gray-400">{{ $activity->user }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">No hay actividad reciente.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Acciones Rápidas</h3>
            <div class="space-y-3">
                <a href="{{ route('processes.create') }}" class="w-full flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition text-gray-700">
                    <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <span class="text-sm font-medium">Nuevo Proceso</span>
                </a>
                <a href="{{ route('users.create') }}" class="w-full flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition text-gray-700">
                    <div class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </div>
                    <span class="text-sm font-medium">Registrar Usuario</span>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('progressChart').getContext('2d');
            const data = @json($chartData);
            
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.map(d => d.mes),
                    datasets: [
                        {
                            label: 'Completados',
                            data: data.map(d => d.completados),
                            backgroundColor: '#4CAF50',
                            borderRadius: 4,
                        },
                        {
                            label: 'Nuevos/Pendientes',
                            data: data.map(d => d.pendientes),
                            backgroundColor: '#FFA726',
                            borderRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f0f0f0'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>