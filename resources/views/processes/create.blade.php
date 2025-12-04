<x-app-layout>
    <div class="max-w-4xl mx-auto" x-data="{ 
        objectives: [''], 
        documents: [''],
        addObj() { this.objectives.push('') },
        removeObj(idx) { this.objectives.splice(idx, 1) },
        addDoc() { this.documents.push('') },
        removeDoc(idx) { this.documents.splice(idx, 1) }
    }">
        <div class="mb-6">
            <a href="{{ route('processes.active') }}" class="flex items-center gap-2 text-[#1976D2] hover:underline mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Volver
            </a>
            <h1 class="text-[24px] font-bold text-[rgba(0,0,0,0.87)]">Crear Nuevo Proceso</h1>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-[0_2px_4px_rgba(0,0,0,0.1)]">
            <form method="POST" action="{{ route('processes.store') }}" class="space-y-6">
                @csrf

                <div>
                    <h3 class="text-[18px] font-medium mb-4">Información Básica</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Título del Proceso</label>
                            <input type="text" name="name" required class="w-full px-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-[#F5F5F5] focus:bg-white focus:border-[#1976D2] focus:ring-0">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Área</label>
                                <select name="area_id" required class="w-full px-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-[#F5F5F5] focus:bg-white focus:border-[#1976D2] focus:ring-0">
                                    @foreach($areas as $area)
                                        <option value="{{ $area->id }}">{{ $area->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Total Instituciones</label>
                                <input type="number" name="total_institutions" required min="1" class="w-full px-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-[#F5F5F5] focus:bg-white focus:border-[#1976D2] focus:ring-0">
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-[18px] font-medium mb-4">Fechas</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="date" name="start_date" required class="w-full px-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-[#F5F5F5] focus:bg-white focus:border-[#1976D2] focus:ring-0">
                        <input type="date" name="end_date" required class="w-full px-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-[#F5F5F5] focus:bg-white focus:border-[#1976D2] focus:ring-0">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-[18px] font-medium">Objetivos</h3>
                        <button type="button" @click="addObj()" class="text-[#1976D2] text-sm font-medium border border-[#1976D2] px-3 py-1 rounded hover:bg-[#E3F2FD]">+ Agregar</button>
                    </div>
                    <div class="space-y-3">
                        <template x-for="(obj, index) in objectives" :key="index">
                            <div class="flex gap-2">
                                <input type="text" :name="'objectives[]'" x-model="objectives[index]" placeholder="Objetivo..." class="flex-1 px-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-[#F5F5F5] focus:bg-white focus:border-[#1976D2] focus:ring-0">
                                <button type="button" @click="removeObj(index)" class="text-[#F44336] p-2 hover:bg-[#FFEBEE] rounded" x-show="objectives.length > 1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-[18px] font-medium">Documentos Requeridos</h3>
                        <button type="button" @click="addDoc()" class="text-[#1976D2] text-sm font-medium border border-[#1976D2] px-3 py-1 rounded hover:bg-[#E3F2FD]">+ Agregar</button>
                    </div>
                    <div class="space-y-3">
                        <template x-for="(doc, index) in documents" :key="index">
                            <div class="flex gap-2">
                                <input type="text" :name="'required_documents[]'" x-model="documents[index]" placeholder="Documento..." class="flex-1 px-4 py-3 rounded-lg border border-[rgba(0,0,0,0.12)] bg-[#F5F5F5] focus:bg-white focus:border-[#1976D2] focus:ring-0">
                                <button type="button" @click="removeDoc(index)" class="text-[#F44336] p-2 hover:bg-[#FFEBEE] rounded" x-show="documents.length > 1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-[rgba(0,0,0,0.12)]">
                    <a href="{{ route('processes.active') }}" class="px-6 py-3 text-[#1976D2] font-medium hover:bg-[#E3F2FD] rounded-lg transition-colors">Cancelar</a>
                    <button type="submit" class="px-6 py-3 bg-[#1976D2] text-white font-medium rounded-lg hover:bg-[#1565C0] transition-colors shadow-md">Crear Proceso</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>