<x-app-layout>
    <div class="mb-8">
        <p class="text-[16px] text-[rgba(0,0,0,0.6)] mb-1">Buenos días</p>
        <h1 class="text-[32px] font-bold text-[rgba(0,0,0,0.87)]">
            Bienvenido(a): {{ Auth::user()->name }}
        </h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="md-card p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[rgba(0,0,0,0.6)] mb-2">Total Procesos Activos</p>
                    <p class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-2">156</p>
                    <div class="flex items-center gap-1 text-sm font-medium text-[#4CAF50]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        <span>12%</span>
                        <span class="text-[rgba(0,0,0,0.6)] font-normal">vs mes anterior</span>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-[#E3F2FD] text-[#1976D2]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
        </div>

        <div class="md-card p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[rgba(0,0,0,0.6)] mb-2">Informes Pendientes</p>
                    <p class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-2">23</p>
                    <div class="flex items-center gap-1 text-sm font-medium text-[#F44336]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        <span>5%</span>
                        <span class="text-[rgba(0,0,0,0.6)] font-normal">vs mes anterior</span>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-[#FFF3E0] text-[#FF9800]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </div>

        <div class="md-card p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[rgba(0,0,0,0.6)] mb-2">Próximos Vencimientos</p>
                    <p class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-2">8</p>
                    <div class="flex items-center gap-1 text-sm font-medium text-[#4CAF50]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        <span>2</span>
                        <span class="text-[rgba(0,0,0,0.6)] font-normal">nuevos esta semana</span>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-[#FFEBEE] text-[#F44336]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>

        <div class="md-card p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-[rgba(0,0,0,0.6)] mb-2">Instituciones Asignadas</p>
                    <p class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-2">42</p>
                    <div class="flex items-center gap-1 text-sm font-medium text-[rgba(0,0,0,0.6)]">
                        <span class="font-normal">Sin cambios</span>
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-[#E0F2F1] text-[#26A69A]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="md-card p-6 h-80 flex items-center justify-center border-2 border-dashed border-gray-200">
            <span class="text-gray-400">Gráfico de Progreso</span>
        </div>
        <div class="md-card p-6 h-80 flex items-center justify-center border-2 border-dashed border-gray-200">
            <span class="text-gray-400">Próximos Vencimientos (Tabla)</span>
        </div>
    </div>
</x-app-layout>s