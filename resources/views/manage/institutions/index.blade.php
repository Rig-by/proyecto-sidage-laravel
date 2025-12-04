<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Gestión de Instituciones</h1>
                <p class="text-gray-600">Administra las instituciones educativas del sistema</p>
            </div>
            <button class="bg-[#1e3a8a] hover:bg-[#1e3a8a]/90 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nueva Institución
            </button>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" placeholder="Buscar institución por nombre o código..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1e3a8a] focus:border-transparent text-sm">
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hidden lg:block">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="font-medium text-gray-900">Listado Oficial</h3>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                    {{ count($institutions) }} instituciones
                </span>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 font-medium">
                    <tr>
                        <th class="px-6 py-4">Código</th>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Nivel</th>
                        <th class="px-6 py-4">Director</th>
                        <th class="px-6 py-4 text-center">Est. / Doc.</th>
                        <th class="px-6 py-4">Ubicación</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($institutions as $item)
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-6 py-4 text-gray-500 font-mono text-xs">{{ $item->id }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $item->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->level }}</td>
                        <td class="px-6 py-4 text-gray-900">{{ $item->director }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-gray-900 font-medium">{{ $item->students }}</span>
                            <span class="text-gray-400 mx-1">/</span>
                            <span class="text-gray-600">{{ $item->teachers }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            <div class="flex items-center gap-1">
                                <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $item->location }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button class="p-1 text-gray-400 hover:text-[#1e3a8a] transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
                                <button class="p-1 text-gray-400 hover:text-red-600 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:hidden">
            @foreach($institutions as $item)
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="font-bold text-gray-900">{{ $item->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $item->id }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">{{ $item->status }}</span>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-gray-50 p-2 rounded">
                            <div class="text-gray-500 text-xs">Director</div>
                            <div class="font-medium truncate">{{ $item->director }}</div>
                        </div>
                        <div class="bg-gray-50 p-2 rounded">
                            <div class="text-gray-500 text-xs">Nivel</div>
                            <div class="font-medium">{{ $item->level }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 text-gray-600 pt-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $item->location }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>