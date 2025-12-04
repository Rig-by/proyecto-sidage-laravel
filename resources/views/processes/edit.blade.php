<x-app-layout>
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('processes.active') }}" class="flex items-center gap-2 text-[#1976D2] hover:underline mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Volver a Procesos
            </a>
            <h1 class="text-[24px] font-bold text-[rgba(0,0,0,0.87)]">Editar Proceso: {{ $process->name }}</h1>
        </div>

        <div class="md-card p-8">
            <form method="POST" action="{{ route('processes.update', $process) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Título del Proceso *</label>
                    <input type="text" name="name" value="{{ old('name', $process->name) }}" required 
                           class="w-full px-4 py-2.5 bg-[#F5F5F5] border border-[rgba(0,0,0,0.12)] rounded-lg focus:bg-white focus:border-[#1976D2] focus:ring-0">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Área Responsable *</label>
                        <select name="area_id" required class="w-full px-4 py-2.5 bg-[#F5F5F5] border border-[rgba(0,0,0,0.12)] rounded-lg focus:bg-white focus:border-[#1976D2] focus:ring-0">
                            <option value="">Seleccionar...</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}" {{ $process->area_id == $area->id ? 'selected' : '' }}>
                                    {{ $area->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Responsable</label>
                        <select name="responsible_id" class="w-full px-4 py-2.5 bg-[#F5F5F5] border border-[rgba(0,0,0,0.12)] rounded-lg focus:bg-white focus:border-[#1976D2] focus:ring-0">
                            <option value="">Sin asignar</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $process->responsible_id == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Fecha Inicio *</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $process->start_date->format('Y-m-d')) }}" required 
                               class="w-full px-4 py-2.5 bg-[#F5F5F5] border border-[rgba(0,0,0,0.12)] rounded-lg focus:bg-white focus:border-[#1976D2] focus:ring-0">
                    </div>
                    <div>
                        <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Fecha Fin *</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $process->end_date->format('Y-m-d')) }}" required 
                               class="w-full px-4 py-2.5 bg-[#F5F5F5] border border-[rgba(0,0,0,0.12)] rounded-lg focus:bg-white focus:border-[#1976D2] focus:ring-0">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                    <div>
                        <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Estado Actual</label>
                        <select name="status" required class="w-full px-4 py-2.5 bg-white border border-[rgba(0,0,0,0.12)] rounded-lg focus:border-[#1976D2] focus:ring-0">
                            <option value="open" {{ $process->status == 'open' ? 'selected' : '' }}>Activo</option>
                            <option value="in_progress" {{ $process->status == 'in_progress' ? 'selected' : '' }}>En Proceso</option>
                            <option value="pending" {{ $process->status == 'pending' ? 'selected' : '' }}>Pendiente</option>
                            <option value="completed" {{ $process->status == 'completed' ? 'selected' : '' }}>Completado (Archivar)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Progreso (%)</label>
                        <div class="flex items-center gap-2">
                            <input type="range" name="progress" min="0" max="100" value="{{ old('progress', $process->progress ?? 0) }}" 
                                   class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#1976D2]"
                                   oninput="document.getElementById('progressVal').innerText = this.value + '%'">
                            <span id="progressVal" class="text-sm font-bold text-[#1976D2] w-12 text-right">{{ $process->progress ?? 0 }}%</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[14px] font-medium text-[rgba(0,0,0,0.6)] mb-1">Descripción</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2.5 bg-[#F5F5F5] border border-[rgba(0,0,0,0.12)] rounded-lg focus:bg-white focus:border-[#1976D2] focus:ring-0 resize-none">{{ old('description', $process->description) }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-[rgba(0,0,0,0.12)]">
                    <a href="{{ route('processes.active') }}" class="px-6 py-2.5 text-[#1976D2] font-medium hover:bg-[#E3F2FD] rounded-lg transition-colors">Cancelar</a>
                    <button type="submit" class="px-6 py-2.5 bg-[#1976D2] text-white font-medium rounded-lg hover:bg-[#1565C0] transition-colors shadow-md">
                        Actualizar Proceso
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>