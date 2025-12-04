<x-app-layout>
    <div class="space-y-6" x-data="{ modalOpen: false }">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Gestionar Avances Académicos</h1>
                <p class="text-gray-600">Registra y actualiza los avances académicos</p>
            </div>
            <button @click="modalOpen = true" class="bg-[#1e3a8a] hover:bg-[#1e3a8a]/90 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nuevo Avance
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($records as $item)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">
                                {{ $item->student->name }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $item->student->email }}
                            </p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#1e3a8a] text-white">
                            Nota: {{ $item->score }}
                        </span>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wide">Curso</div>
                            <div class="text-sm font-medium text-gray-900">{{ $item->course }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wide">Período</div>
                            <div class="text-sm font-medium text-gray-900">{{ $item->period }}</div>
                        </div>
                    </div>
                    
                    <div class="flex gap-2 pt-4 mt-2 border-t border-gray-100">
                        <button class="flex-1 px-3 py-1.5 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 flex items-center justify-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg> 
                            Editar
                        </button>
                        <button class="px-3 py-1.5 border border-gray-300 rounded text-sm text-red-600 hover:bg-red-50 hover:border-red-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="modalOpen = false">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Registrar Nuevo Avance</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500 mb-4">Complete los campos para registrar un nuevo avance académico.</p>

                                    <form method="POST" action="{{ route('academic.store') }}" class="space-y-4">
                                        @csrf

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Estudiante</label>
                                            <select name="user_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-[#1e3a8a] focus:border-[#1e3a8a] sm:text-sm rounded-md border">
                                                @foreach($students as $student)
                                                <option value="{{ $student->id }}">{{ $student->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Curso</label>
                                                <select name="course" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-[#1e3a8a] focus:border-[#1e3a8a] sm:text-sm rounded-md border">
                                                    <option value="Matemática">Matemática</option>
                                                    <option value="Comunicación">Comunicación</option>
                                                    <option value="Ciencias">Ciencias</option>
                                                    <option value="Historia">Historia</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Nota (0-20)</label>
                                                <input type="number" name="score" min="0" max="20" step="0.1" required class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md border p-2 focus:ring-[#1e3a8a] focus:border-[#1e3a8a]">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Período</label>
                                            <select name="period" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-[#1e3a8a] focus:border-[#1e3a8a] sm:text-sm rounded-md border">
                                                <option value="2024 - Trimestre 1">2024 - Trimestre 1</option>
                                                <option value="2024 - Trimestre 2">2024 - Trimestre 2</option>
                                                <option value="2024 - Trimestre 3">2024 - Trimestre 3</option>
                                            </select>
                                        </div>

                                        <input type="hidden" name="grade_level" value="5to Secundaria">

                                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2 -mx-6 -mb-4 mt-4">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#1e3a8a] text-base font-medium text-white hover:bg-[#1e3a8a]/90 sm:ml-3 sm:w-auto sm:text-sm">
                                                Guardar
                                            </button>
                                            <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="modalOpen = false">
                                                Cancelar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                        <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#1e3a8a] text-base font-medium text-white hover:bg-[#1e3a8a]/90 sm:ml-3 sm:w-auto sm:text-sm" @click="modalOpen = false">
                            Guardar
                        </button>
                        <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="modalOpen = false">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>