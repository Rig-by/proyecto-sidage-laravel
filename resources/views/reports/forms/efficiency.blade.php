<x-app-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Eficiencia Educativa</h1>
            <p class="text-gray-600">Indicadores de rendimiento y eficiencia institucional</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-sm font-medium text-gray-500">Eficiencia Promedio</h3>
                    <div class="p-2 bg-green-100 rounded-full">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-gray-900">93.2%</div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-50 text-green-700 border border-green-200 mt-1">Excelente</span>
            </div>
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-sm font-medium text-gray-500">Total Estudiantes</h3>
                    <div class="p-2 bg-blue-100 rounded-full">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-gray-900">950</div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200 mt-1">4 Instituciones</span>
            </div>
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-sm font-medium text-gray-500">Aprobados</h3>
                    <div class="p-2 bg-purple-100 rounded-full">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-gray-900">886</div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-50 text-purple-700 border border-purple-200 mt-1">93.3%</span>
            </div>
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-sm font-medium text-gray-500">Asistencia</h3>
                    <div class="p-2 bg-orange-100 rounded-full">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-gray-900">91.5%</div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-orange-50 text-orange-700 border border-orange-200 mt-1">Satisfactorio</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hidden md:block">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Eficiencia por Institución</h3>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 font-medium">
                    <tr>
                        <th class="px-6 py-4">Institución</th>
                        <th class="px-6 py-4 text-center">Aprobados</th>
                        <th class="px-6 py-4 text-center">Desaprobados</th>
                        <th class="px-6 py-4 text-center">% Eficiencia</th>
                        <th class="px-6 py-4 text-center">% Asistencia</th>
                        <th class="px-6 py-4 text-right">Nivel</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($data as $item)
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $item->institution }}</td>
                        <td class="px-6 py-4 text-center">{{ $item->approved }}</td>
                        <td class="px-6 py-4 text-center text-red-600">{{ $item->failed }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="w-10 text-right font-medium">{{ $item->efficiency }}%</span>
                                <div class="flex-1 bg-gray-200 rounded-full h-2 w-24">
                                    <div class="bg-[#1e3a8a] h-2 rounded-full" style="width: {{ $item->efficiency }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="w-10 text-right font-medium">{{ $item->attendance }}%</span>
                                <div class="flex-1 bg-gray-200 rounded-full h-2 w-24">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: {{ $item->attendance }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-green-100 text-green-800">Alto</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 gap-4 md:hidden">
            @foreach($data as $item)
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                <div class="flex justify-between items-start mb-3">
                    <h3 class="font-bold text-gray-900">{{ $item->institution }}</h3>
                    <span class="px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Nivel Alto</span>
                </div>
                <div class="space-y-3">
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div class="bg-gray-50 p-2 rounded">
                            <div class="text-gray-500 text-xs">Aprobados</div>
                            <div class="font-semibold">{{ $item->approved }}</div>
                        </div>
                        <div class="bg-gray-50 p-2 rounded">
                            <div class="text-gray-500 text-xs">Desaprobados</div>
                            <div class="font-semibold text-red-600">{{ $item->failed }}</div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-500">Eficiencia</span>
                            <span class="font-medium">{{ $item->efficiency }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-1.5">
                            <div class="bg-[#1e3a8a] h-1.5 rounded-full" style="width: {{ $item->efficiency }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>