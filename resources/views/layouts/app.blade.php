<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIGE Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex" x-data="{ sidebarOpen: true }">
        
        <aside class="fixed inset-y-0 left-0 z-50 w-[280px] bg-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 border-r border-[rgba(0,0,0,0.12)]"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <div class="h-[72px] flex items-center px-6 border-b border-[rgba(0,0,0,0.12)]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-[#1976D2] text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-[18px] text-[rgba(0,0,0,0.87)]">SIGE Admin</h2>
                        <p class="text-[12px] text-[rgba(0,0,0,0.6)]">Sistema de Gestión</p>
                    </div>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden ml-auto p-2 text-gray-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 py-6 px-4 space-y-1 overflow-y-auto">
                
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#1976D2] text-white' : 'text-[rgba(0,0,0,0.87)] hover:bg-[#F5F5F5]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span class="text-[15px] font-medium">Dashboard</span>
                </a>

                <div x-data="{ open: {{ request()->routeIs('processes.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" 
                            class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-[rgba(0,0,0,0.87)] hover:bg-[#F5F5F5] transition-all duration-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            <span class="text-[15px] font-medium">Procesos</span>
                        </div>
                        <svg class="w-4 h-4 text-gray-500 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <div x-show="open" x-collapse class="ml-4 mt-1 space-y-1">
                        <a href="{{ route('processes.active') }}" 
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm {{ request()->routeIs('processes.active') ? 'bg-[#1976D2] text-white' : 'text-[rgba(0,0,0,0.6)] hover:bg-[#F5F5F5]' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('processes.active') ? 'bg-white' : 'bg-gray-400' }}"></div> Activos
                        </a>
                        <a href="{{ route('processes.archived') }}" 
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm {{ request()->routeIs('processes.archived') ? 'bg-[#1976D2] text-white' : 'text-[rgba(0,0,0,0.6)] hover:bg-[#F5F5F5]' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('processes.archived') ? 'bg-white' : 'bg-gray-400' }}"></div> Archivo
                        </a>
                    </div>
                </div>

                <div x-data="{ open: {{ request()->routeIs('reports.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" 
                            class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-[rgba(0,0,0,0.87)] hover:bg-[#F5F5F5] transition-all duration-200">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="text-[15px] font-medium">Informes</span>
                        </div>
                        <svg class="w-4 h-4 text-gray-500 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <div x-show="open" x-collapse class="ml-4 mt-1 space-y-1">
                        <a href="{{ route('reports.pending') }}" 
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm {{ request()->routeIs('reports.pending') ? 'bg-[#1976D2] text-white' : 'text-[rgba(0,0,0,0.6)] hover:bg-[#F5F5F5]' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('reports.pending') ? 'bg-white' : 'bg-gray-400' }}"></div> Pendientes
                        </a>
                        <a href="{{ route('reports.all') }}" 
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm {{ request()->routeIs('reports.all') ? 'bg-[#1976D2] text-white' : 'text-[rgba(0,0,0,0.6)] hover:bg-[#F5F5F5]' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('reports.all') ? 'bg-white' : 'bg-gray-400' }}"></div> Todos
                        </a>
                        <a href="{{ route('reports.assignment') }}" 
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm {{ request()->routeIs('reports.assignment') ? 'bg-[#1976D2] text-white' : 'text-[rgba(0,0,0,0.6)] hover:bg-[#F5F5F5]' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('reports.assignment') ? 'bg-white' : 'bg-gray-400' }}"></div> Asignación
                        </a>
                    </div>
                </div>

                <a href="{{ route('users.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('users.*') ? 'bg-[#1976D2] text-white' : 'text-[rgba(0,0,0,0.87)] hover:bg-[#F5F5F5]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span class="text-[15px] font-medium">Usuarios</span>
                </a>

                <a href="{{ route('settings.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('settings.*') ? 'bg-[#1976D2] text-white' : 'text-[rgba(0,0,0,0.87)] hover:bg-[#F5F5F5]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="text-[15px] font-medium">Configuración</span>
                </a>

            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-[#FAFAFA]">
            
            <header class="h-[72px] bg-white border-b border-[rgba(0,0,0,0.12)] flex items-center justify-between px-6 sticky top-0 z-30 shadow-sm">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="hidden md:flex items-center text-sm text-[rgba(0,0,0,0.6)]">
                        <span>SIGE</span>
                        <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <span class="font-medium text-[rgba(0,0,0,0.87)]">{{ ucfirst(Request::segment(1) ?? 'Dashboard') }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <button class="relative p-2 text-[rgba(0,0,0,0.6)] hover:bg-gray-100 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="absolute top-1 right-1 h-2 w-2 rounded-full bg-red-500"></span>
                    </button>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-3 px-3 py-1.5 rounded-lg hover:bg-gray-100 transition">
                            <div class="w-9 h-9 rounded-full bg-[#1976D2] text-white flex items-center justify-center font-bold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-medium text-[rgba(0,0,0,0.87)]">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-[rgba(0,0,0,0.6)]">Administrador</div>
                            </div>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 border border-gray-100" style="display: none;">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-6 max-w-[1600px] mx-auto w-full">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>