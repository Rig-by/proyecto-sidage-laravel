<x-app-layout>
    <div class="mb-6">
        <h1 class="text-[32px] font-bold text-[rgba(0,0,0,0.87)]">Configuración del Sistema</h1>
        <p class="text-[rgba(0,0,0,0.6)]">Administra las variables globales y preferencias</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div x-data="{ activeTab: 'general' }" class="flex flex-col lg:flex-row gap-6">
        
        <div class="w-full lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <nav class="flex flex-col p-2 space-y-1">
                    <button @click="activeTab = 'general'" 
                            :class="activeTab === 'general' ? 'bg-blue-50 text-[#1976D2]' : 'text-gray-600 hover:bg-gray-50'"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors text-left">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        General
                    </button>
                    
                    <button @click="activeTab = 'system'" 
                            :class="activeTab === 'system' ? 'bg-blue-50 text-[#1976D2]' : 'text-gray-600 hover:bg-gray-50'"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors text-left">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                        Sistema
                    </button>

                    <button @click="activeTab = 'mail'" 
                            :class="activeTab === 'mail' ? 'bg-blue-50 text-[#1976D2]' : 'text-gray-600 hover:bg-gray-50'"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors text-left">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Notificaciones
                    </button>
                </nav>
            </div>
        </div>

        <div class="flex-1">
            <form action="{{ route('settings.update') }}" method="POST">
                @csrf
                
                <div x-show="activeTab === 'general'" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-lg font-bold text-gray-800">Ajustes Generales</h2>
                        <p class="text-sm text-gray-500">Información básica de la aplicación.</p>
                    </div>
                    
                    @if(isset($settings['general']))
                        @foreach($settings['general'] as $setting)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ $setting->label }}</label>
                            <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" 
                                   class="w-full rounded-lg border-gray-300 focus:border-[#1976D2] focus:ring-[#1976D2]">
                        </div>
                        @endforeach
                    @else
                        <p class="text-gray-500 italic">No hay configuraciones generales disponibles.</p>
                    @endif
                </div>

                <div x-show="activeTab === 'system'" style="display: none;" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-lg font-bold text-gray-800">Sistema</h2>
                        <p class="text-sm text-gray-500">Opciones avanzadas y mantenimiento.</p>
                    </div>

                    @if(isset($settings['system']))
                        @foreach($settings['system'] as $setting)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div>
                                <p class="font-medium text-gray-800">{{ $setting->label }}</p>
                                <p class="text-xs text-gray-500">Activa o desactiva esta función.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="{{ $setting->key }}" value="1" class="sr-only peer" {{ $setting->value == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#1976D2]"></div>
                            </label>
                        </div>
                        @endforeach
                    @endif
                </div>

                <div x-show="activeTab === 'mail'" style="display: none;" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                    <div class="border-b border-gray-100 pb-4">
                        <h2 class="text-lg font-bold text-gray-800">Notificaciones</h2>
                        <p class="text-sm text-gray-500">Configuración de alertas y correos.</p>
                    </div>

                    @if(isset($settings['mail']))
                        @foreach($settings['mail'] as $setting)
                             @if($setting->type === 'boolean')
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $setting->label }}</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="{{ $setting->key }}" value="1" class="sr-only peer" {{ $setting->value == '1' ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#1976D2]"></div>
                                    </label>
                                </div>
                             @else
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ $setting->label }}</label>
                                    <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full rounded-lg border-gray-300">
                                </div>
                             @endif
                        @endforeach
                    @endif
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-[#1976D2] text-white px-6 py-2.5 rounded-lg shadow-sm hover:bg-blue-700 font-medium transition-colors">
                        Guardar Cambios
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>