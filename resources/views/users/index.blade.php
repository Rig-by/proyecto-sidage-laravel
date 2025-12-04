<x-app-layout>
    <div x-data="userManagement()" class="mb-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-[32px] font-bold text-[rgba(0,0,0,0.87)]">Gestión de Usuarios</h1>
                <p class="text-[rgba(0,0,0,0.6)]">Administra el acceso y roles del sistema</p>
            </div>
            <button @click="openCreateModal()" 
                    class="flex items-center gap-2 bg-[#1976D2] text-white px-4 py-2.5 rounded-lg hover:bg-blue-700 transition shadow-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nuevo Usuario
            </button>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-200">
                {{ session('error') }}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 text-red-600 rounded-lg border border-red-100 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-4 border-b border-gray-100 bg-gray-50 flex flex-col md:flex-row gap-4">
                <form method="GET" class="flex-1 flex gap-4 w-full">
                    <div class="flex-1 relative">
                        <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Buscar por nombre o email..." 
                               class="w-full pl-10 rounded-lg border-gray-300 focus:border-[#1976D2] focus:ring-[#1976D2]">
                    </div>
                    <select name="role" class="rounded-lg border-gray-300 focus:border-[#1976D2] focus:ring-[#1976D2]" onchange="this.form.submit()">
                        <option value="">Todos los Roles</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Usuario</option>
                        <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>Estudiante</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-[13px] font-medium text-[rgba(0,0,0,0.6)] uppercase">
                            <th class="px-6 py-4">Usuario</th>
                            <th class="px-6 py-4">Rol</th>
                            <th class="px-6 py-4">Fecha Registro</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#E3F2FD] text-[#1976D2] flex items-center justify-center font-bold text-lg uppercase">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $roleClasses = [
                                        'admin' => 'bg-purple-100 text-purple-700 border-purple-200',
                                        'user' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'student' => 'bg-green-100 text-green-700 border-green-200',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-medium border {{ $roleClasses[$user->role] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($user->role == 'admin' ? 'Administrador' : ($user->role == 'user' ? 'Usuario' : 'Estudiante')) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button @click="openEditModal({{ $user }})" class="p-1 text-gray-400 hover:text-[#1976D2] transition-colors" title="Editar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    
                                    @if(auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-gray-400 hover:text-red-600 transition-colors" title="Eliminar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    <p>No se encontraron usuarios.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $users->links() }}
            </div>
            @endif
        </div>

        <div x-show="isModalOpen" 
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-title" role="dialog" aria-modal="true">
            
            <div x-show="isModalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" 
                 @click="closeModal()"></div>

            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="isModalOpen"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                    
                    <form :action="formAction" method="POST" class="p-6">
                        @csrf
                        <input type="hidden" name="_method" :value="isEditing ? 'PUT' : 'POST'">
                        
                        <div class="flex justify-between items-start mb-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">
                                <span x-text="isEditing ? 'Editar Usuario' : 'Nuevo Usuario'"></span>
                            </h3>
                            <button type="button" @click="closeModal()" class="text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Cerrar</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                                <input type="text" name="name" x-model="formData.name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1976D2] focus:ring-[#1976D2] sm:text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                                <input type="email" name="email" x-model="formData.email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1976D2] focus:ring-[#1976D2] sm:text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Rol</label>
                                <select name="role" x-model="formData.role" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1976D2] focus:ring-[#1976D2] sm:text-sm">
                                    <option value="user">Usuario</option>
                                    <option value="admin">Administrador</option>
                                    <option value="student">Estudiante</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    <span x-text="isEditing ? 'Nueva Contraseña (Opcional)' : 'Contraseña'"></span>
                                </label>
                                <input type="password" name="password" :required="!isEditing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1976D2] focus:ring-[#1976D2] sm:text-sm">
                                <p x-show="isEditing" class="mt-1 text-xs text-gray-500">Dejar en blanco para mantener la actual.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Confirmar Contraseña</label>
                                <input type="password" name="password_confirmation" :required="!isEditing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1976D2] focus:ring-[#1976D2] sm:text-sm">
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" @click="closeModal()" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[#1976D2] focus:ring-offset-2">Cancelar</button>
                            <button type="submit" class="rounded-md border border-transparent bg-[#1976D2] px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-[#1976D2] focus:ring-offset-2">
                                <span x-text="isEditing ? 'Actualizar' : 'Guardar'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function userManagement() {
            return {
                isModalOpen: false,
                isEditing: false,
                formAction: '{{ route("users.store") }}',
                formData: {
                    name: '',
                    email: '',
                    role: 'user'
                },
                openCreateModal() {
                    this.isEditing = false;
                    this.formAction = '{{ route("users.store") }}';
                    this.formData = { name: '', email: '', role: 'user' };
                    this.isModalOpen = true;
                },
                openEditModal(user) {
                    this.isEditing = true;
                    // Construimos la URL de update dinámicamente
                    this.formAction = `/usuarios/${user.id}`;
                    this.formData = {
                        name: user.name,
                        email: user.email,
                        role: user.role
                    };
                    this.isModalOpen = true;
                },
                closeModal() {
                    this.isModalOpen = false;
                }
            }
        }
    </script>
</x-app-layout>