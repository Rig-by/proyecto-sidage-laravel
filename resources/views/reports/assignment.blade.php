<x-app-layout>
    <div x-data="assignmentManager()" class="h-[calc(100vh-100px)] flex flex-col">
        
        <div class="mb-6 flex justify-between items-end flex-shrink-0">
            <div>
                <h1 class="text-[32px] font-bold text-[rgba(0,0,0,0.87)] mb-1">Asignación de Informes</h1>
                <p class="text-[rgba(0,0,0,0.6)]">Gestión masiva de responsables por institución</p>
            </div>
            
            <div class="flex gap-4">
                <div class="px-4 py-2 bg-green-50 rounded-lg border border-green-100 text-green-700">
                    <span class="block text-xs font-medium uppercase">Asignadas</span>
                    <span class="text-xl font-bold">{{ $assignedStats['assigned'] }}</span>
                </div>
                <div class="px-4 py-2 bg-orange-50 rounded-lg border border-orange-100 text-orange-700">
                    <span class="block text-xs font-medium uppercase">Pendientes</span>
                    <span class="text-xl font-bold">{{ $assignedStats['pending'] }}</span>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200 flex items-center gap-2 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('reports.assign.store') }}" method="POST" id="assignForm" class="flex-1 min-h-0">
            @csrf
            <input type="hidden" name="process_id" value="{{ $selectedProcessId }}">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 h-full">
                
                <div class="lg:col-span-3 flex flex-col gap-4 overflow-y-auto">
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4">Contexto</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Proceso Activo</label>
                                <select onchange="window.location.href='?process_id='+this.value" 
                                        class="w-full rounded-lg border-gray-300 focus:border-[#1976D2] focus:ring-[#1976D2] text-sm bg-gray-50">
                                    @foreach($activeProcesses as $proc)
                                        <option value="{{ $proc->id }}" {{ $selectedProcessId == $proc->id ? 'selected' : '' }}>
                                            {{ $proc->name }}
                                        </option>
                                    @endforeach
                                    @if($activeProcesses->isEmpty())
                                        <option value="">No hay procesos activos</option>
                                    @endif
                                </select>
                            </div>

                            <div class="border-t border-gray-100 pt-4">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Filtrar Instituciones</label>
                                <input type="text" x-model="searchInst" placeholder="Buscar IE..." 
                                       class="w-full rounded-lg border-gray-300 text-sm mb-3">
                                
                                <select x-model="filterStatus" class="w-full rounded-lg border-gray-300 text-sm">
                                    <option value="all">Todos los estados</option>
                                    <option value="assigned">Asignadas</option>
                                    <option value="pending">Sin asignar</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 flex flex-col bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <div>
                            <h3 class="font-bold text-gray-800">Instituciones</h3>
                            <p class="text-xs text-gray-500">Selecciona una o varias</p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" @click="selectAllVisible()" class="text-xs text-[#1976D2] font-medium hover:underline">
                                Seleccionar Visibles
                            </button>
                            <span class="text-gray-300">|</span>
                            <button type="button" @click="selectedInstitutions = []" class="text-xs text-gray-500 hover:text-gray-700">
                                Limpiar
                            </button>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto p-4 bg-gray-50/50">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($institutions as $inst)
                                <div x-show="matchesSearch('{{ strtolower($inst->name) }}', '{{ $inst->responsible_id ? 'assigned' : 'pending' }}')"
                                     @click="toggleInstitution({{ $inst->id }})"
                                     class="relative p-3 rounded-lg border transition-all duration-200 cursor-pointer group hover:shadow-md"
                                     :class="selectedInstitutions.includes({{ $inst->id }}) 
                                        ? 'bg-blue-50 border-[#1976D2] ring-1 ring-[#1976D2]' 
                                        : 'bg-white border-gray-200 hover:border-blue-300'">
                                    
                                    <div class="flex items-start gap-3">
                                        <div class="mt-1">
                                            <div class="w-5 h-5 rounded border flex items-center justify-center transition-colors"
                                                 :class="selectedInstitutions.includes({{ $inst->id }}) ? 'bg-[#1976D2] border-[#1976D2]' : 'border-gray-300 bg-white'">
                                                <svg x-show="selectedInstitutions.includes({{ $inst->id }})" class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                            <input type="checkbox" name="institution_ids[]" value="{{ $inst->id }}" 
                                                   x-model="selectedInstitutions" class="hidden">
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-800 truncate">{{ $inst->name }}</p>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="px-2 py-0.5 rounded text-[10px] bg-gray-100 text-gray-600 border border-gray-200">
                                                    {{ $inst->level ?? 'General' }}
                                                </span>
                                            </div>
                                            
                                            <div class="mt-2 pt-2 border-t border-gray-100 flex items-center gap-1.5">
                                                @if($inst->responsible_id)
                                                    <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                                    <span class="text-xs text-gray-600 truncate max-w-[120px]" title="{{ $inst->responsible_name }}">
                                                        {{ $inst->responsible_name }}
                                                    </span>
                                                @else
                                                    <div class="w-2 h-2 rounded-full bg-orange-300"></div>
                                                    <span class="text-xs text-gray-400 italic">Sin asignar</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            @if($institutions->isEmpty())
                                <div class="col-span-2 text-center py-10 text-gray-500">
                                    Selecciona un proceso para ver las instituciones.
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="p-3 bg-white border-t border-gray-100 text-xs text-gray-500 text-center">
                        <span x-text="selectedInstitutions.length"></span> instituciones seleccionadas
                    </div>
                </div>

                <div class="lg:col-span-3 flex flex-col h-full">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 flex flex-col h-full">
                        <div class="p-4 border-b border-gray-100 bg-gray-50">
                            <h3 class="font-bold text-gray-800">Asignar Responsable</h3>
                            <p class="text-xs text-gray-500">Elige quién se encargará de la selección</p>
                        </div>

                        <div class="p-3 border-b border-gray-100">
                            <div class="relative">
                                <svg class="w-4 h-4 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" x-model="searchUser" placeholder="Buscar usuario..." 
                                       class="w-full pl-9 py-2 rounded-lg border-gray-200 text-sm focus:border-[#1976D2] focus:ring-[#1976D2]">
                            </div>
                        </div>

                        <div class="flex-1 overflow-y-auto p-2 space-y-1">
                            @foreach($users as $user)
                                <label x-show="userMatches('{{ strtolower($user->name) }}', '{{ strtolower($user->email) }}')" 
                                       class="flex items-center gap-3 p-3 rounded-lg cursor-pointer transition-colors hover:bg-gray-50 border border-transparent"
                                       :class="selectedUser == {{ $user->id }} ? 'bg-blue-50 border-blue-200' : ''">
                                    <input type="radio" name="user_id" value="{{ $user->id }}" x-model="selectedUser" class="hidden">
                                    
                                    <div class="w-8 h-8 rounded-full bg-[#1976D2] text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-800 truncate" 
                                           :class="selectedUser == {{ $user->id }} ? 'text-[#1976D2]' : ''">
                                            {{ $user->name }}
                                        </p>
                                        <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                                    </div>
                                    <div x-show="selectedUser == {{ $user->id }}" class="text-[#1976D2]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <div class="p-4 border-t border-gray-100 bg-gray-50">
                            <button type="submit" 
                                    :disabled="selectedInstitutions.length === 0 || !selectedUser"
                                    class="w-full flex justify-center items-center gap-2 bg-[#1976D2] text-white py-3 rounded-lg font-medium shadow-sm hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                                <span>Asignar</span>
                                <span x-show="selectedInstitutions.length > 0" 
                                      class="bg-white/20 px-2 py-0.5 rounded text-xs" 
                                      x-text="selectedInstitutions.length"></span>
                            </button>
                            <p class="text-[10px] text-gray-400 text-center mt-2">
                                Se actualizarán los responsables seleccionados.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <script>
        function assignmentManager() {
            return {
                selectedInstitutions: [],
                selectedUser: null,
                searchInst: '',
                searchUser: '',
                filterStatus: 'all',
                
                toggleInstitution(id) {
                    if (this.selectedInstitutions.includes(id)) {
                        this.selectedInstitutions = this.selectedInstitutions.filter(i => i !== id);
                    } else {
                        this.selectedInstitutions.push(id);
                    }
                },

                matchesSearch(name, status) {
                    const matchesName = name.includes(this.searchInst.toLowerCase());
                    const matchesStatus = this.filterStatus === 'all' || this.filterStatus === status;
                    return matchesName && matchesStatus;
                },

                userMatches(name, email) {
                    const search = this.searchUser.toLowerCase();
                    return name.includes(search) || email.includes(search);
                },

                selectAllVisible() {
                    // Selecciona solo los IDs que están visibles según el filtro actual
                    const visibleIds = [];
                    // Nota: Esta es una simplificación. En una app real, iteraríamos sobre el DOM o un array de datos JS.
                    // Para Blade + Alpine, la mejor forma es inyectar los datos en JS:
                    const allData = @json($institutions->map(function($i){ 
                        return ['id' => $i->id, 'name' => strtolower($i->name), 'status' => $i->responsible_id ? 'assigned' : 'pending']; 
                    }));

                    allData.forEach(item => {
                        if (item.name.includes(this.searchInst.toLowerCase()) && 
                           (this.filterStatus === 'all' || this.filterStatus === item.status)) {
                            if (!this.selectedInstitutions.includes(item.id)) {
                                this.selectedInstitutions.push(item.id);
                            }
                        }
                    });
                }
            }
        }
    </script>
</x-app-layout>