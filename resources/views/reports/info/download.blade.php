<x-app-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Reportes e Información</h1>
            <p class="text-gray-600">Descarga y gestiona reportes institucionales</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
                <div class="text-2xl font-bold text-[#1e3a8a]">156</div>
                <div class="text-xs text-gray-500">Reportes Totales</div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
                <div class="text-2xl font-bold text-green-600">142</div>
                <div class="text-xs text-gray-500">Disponibles</div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm text-center">
                <div class="text-2xl font-bold text-blue-600">14</div>
                <div class="text-xs text-gray-500">Este mes</div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <h3 class="flex items-center gap-2 text-lg font-medium text-gray-900 mb-4">
                <svg class="w-5 h-5 text-[#1e3a8a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Buscar Reportes
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Buscar reporte..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1e3a8a] focus:border-transparent text-sm">
                </div>
                <select class="px-4 py-2 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-[#1e3a8a]">
                    <option>Todos los tipos</option>
                    <option>Matrícula</option>
                    <option>Evaluación</option>
                </select>
                <select class="px-4 py-2 border border-gray-300 rounded-lg bg-white text-sm focus:ring-2 focus:ring-[#1e3a8a]">
                    <option>Período: Todos</option>
                    <option>2024</option>
                    <option>2023</option>
                </select>
            </div>
        </div>

        <div class="space-y-3">
            @foreach($reports as $report)
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">{{ $report->name }}</h4>
                        <div class="flex flex-wrap gap-2 mt-1 text-xs text-gray-500">
                            <span class="flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg> {{ $report->institution }}</span>
                            <span>•</span>
                            <span>{{ $report->period }}</span>
                            <span>•</span>
                            <span>{{ $report->size }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-3 self-end md:self-center">
                    @php
                        $formatColor = match($report->format) {
                            'PDF' => 'bg-red-100 text-red-700',
                            'Excel' => 'bg-green-100 text-green-700',
                            default => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <span class="px-2 py-1 rounded text-xs font-bold {{ $formatColor }}">{{ $report->format }}</span>
                    
                    <button class="bg-[#1e3a8a] hover:bg-[#1e3a8a]/90 text-white px-4 py-2 rounded-lg flex items-center gap-2 text-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Descargar
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>