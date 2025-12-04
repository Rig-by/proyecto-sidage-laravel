<x-app-layout>
    <div class="mb-6">
        <h1 class="text-[32px] font-bold text-[rgba(0,0,0,0.87)]">Todos los Informes</h1>
        <p class="text-[rgba(0,0,0,0.6)]">Historial completo de asignaciones y entregas</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-4 border-b border-gray-100 flex gap-4 bg-gray-50">
            <form class="flex-1 flex gap-4" method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar proceso o institución..." class="flex-1 rounded-lg border-gray-300 text-sm">
                <select name="status" class="rounded-lg border-gray-300 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completados</option>
                    <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Asignados</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendientes</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm hover:bg-gray-700">Filtrar</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-xs text-gray-500 uppercase font-medium">
                        <th class="px-6 py-4">Proceso</th>
                        <th class="px-6 py-4">Institución</th>
                        <th class="px-6 py-4">Área</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4 text-right">Descargar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($assignments as $assignment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $assignment->process->name ?? 'Proceso Eliminado' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $assignment->institution->name ?? 'Sin IE' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $assignment->process->area->name ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @php
                                $colors = [
                                    'completed' => 'bg-green-100 text-green-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'in_progress' => 'bg-blue-100 text-blue-800',
                                    'assigned' => 'bg-purple-100 text-purple-800'
                                ];
                                $color = $colors[$assignment->status] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $color }}">
                                {{ ucfirst($assignment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">No se encontraron informes.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($assignments->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $assignments->links() }}
        </div>
        @endif
    </div>
</x-app-layout>