<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Gestión de Procesos</h1>
                <p class="text-gray-600">Administra procesos administrativos y académicos</p>
            </div>
            <button class="bg-[#1e3a8a] hover:bg-[#1e3a8a]/90 text-white px-4 py-2 rounded-lg flex items-center gap-2 text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Crear Proceso
            </button>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="relative col-span-1 md:col-span-2">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Buscar por nombre o ID..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1e3a8a] focus:border-transparent">
                </div>
                <select class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-[#1e3a8a]">
                    <option>Todas las áreas</option>
                    <option>Admisión</option>
                    <option>Académico</option>
                </select>
                <select class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-[#1e3a8a]">
                    <option>Todos los estados</option>
                    <option>Activo</option>
                    <option>En Proceso</option>
                </select>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 font-medium border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Área</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Fecha Fin</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($processes as $proc)
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-6 py-4 text-gray-500 font-mono text-xs">{{ $proc->id }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $proc->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $proc->area }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusClass = match($proc->status) {
                                    'Activo' => 'bg-green-100 text-green-800 border-green-200',
                                    'En Proceso' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusClass }}">
                                {{ $proc->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $proc->end_date }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button class="p-1 text-gray-400 hover:text-blue-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></button>
                                <button class="p-1 text-gray-400 hover:text-[#1e3a8a]"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>