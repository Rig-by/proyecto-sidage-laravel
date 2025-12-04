<x-app-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Horas Anuales AIP/CRT</h1>
            <p class="text-gray-600">Control de horas anuales en aulas de innovación pedagógica</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 font-medium">
                    <tr>
                        <th class="px-6 py-4">Institución</th>
                        <th class="px-6 py-4">Responsable</th>
                        <th class="px-6 py-4 text-center">Horas Programadas</th>
                        <th class="px-6 py-4 text-center">Horas Ejecutadas</th>
                        <th class="px-6 py-4">Progreso</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($records as $rec)
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $rec->institution }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $rec->responsible }}</td>
                        <td class="px-6 py-4 text-center">{{ $rec->planned_hours }} h</td>
                        <td class="px-6 py-4 text-center font-bold">{{ $rec->executed_hours }} h</td>
                        <td class="px-6 py-4">
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $rec->progress }}%"></div>
                            </div>
                            <div class="text-xs text-right mt-1 text-gray-500">{{ $rec->progress }}% completado</div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>