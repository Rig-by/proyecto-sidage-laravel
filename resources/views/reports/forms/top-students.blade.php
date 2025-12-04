<x-app-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Primeros Puestos</h1>
            <p class="text-gray-600">Ranking de estudiantes destacados por rendimiento académico</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 font-medium">
                    <tr>
                        <th class="px-6 py-4 text-center">Puesto</th>
                        <th class="px-6 py-4">Estudiante</th>
                        <th class="px-6 py-4">Institución</th>
                        <th class="px-6 py-4">Grado</th>
                        <th class="px-6 py-4 text-center">Promedio Final</th>
                        <th class="px-6 py-4 text-right">Medalla</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $student)
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-6 py-4 text-center">
                            <div class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold {{ $student->rank === 1 ? 'bg-yellow-100 text-yellow-700' : ($student->rank === 2 ? 'bg-gray-200 text-gray-700' : 'bg-orange-100 text-orange-800') }}">
                                {{ $student->rank }}
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $student->student }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $student->institution }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $student->grade }}</td>
                        <td class="px-6 py-4 text-center font-bold text-lg">{{ $student->average }}</td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-xl">
                                {{ $student->rank === 1 ? '🥇' : ($student->rank === 2 ? '🥈' : '🥉') }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>