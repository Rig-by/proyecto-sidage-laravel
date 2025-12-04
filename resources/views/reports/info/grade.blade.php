<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Calificar Informes</h1>
                <p class="text-gray-600">Revisión y aprobación de documentos enviados</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 font-medium">
                    <tr>
                        <th class="px-6 py-4">Documento</th>
                        <th class="px-6 py-4">Institución</th>
                        <th class="px-6 py-4">Fecha Envío</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($pending as $item)
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $item->name }} <br> <span class="text-xs text-gray-500">{{ $item->id }}</span></td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->institution }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->submitted_at }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 border border-orange-200">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-[#1e3a8a] hover:underline font-medium text-sm">Calificar</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>