<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Pengaduan Admin
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Success --}}
            @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
            @endif

            {{-- Dashboard Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

                {{-- Total Pengaduan --}}
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-gray-600">
                    <h3 class="text-sm font-semibold text-gray-500">
                        Total Pengaduan
                    </h3>

                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalPengaduan }}
                    </p>
                </div>

                {{-- Menunggu --}}
                <div class="bg-yellow-50 p-6 rounded-lg shadow border-l-4 border-yellow-500">
                    <h3 class="text-sm font-semibold text-yellow-700">
                        Menunggu
                    </h3>

                    <p class="text-3xl font-bold text-yellow-600 mt-2">
                        {{ $menunggu }}
                    </p>
                </div>

                {{-- Diproses --}}
                <div class="bg-blue-50 p-6 rounded-lg shadow border-l-4 border-blue-500">
                    <h3 class="text-sm font-semibold text-blue-700">
                        Diproses
                    </h3>

                    <p class="text-3xl font-bold text-blue-600 mt-2">
                        {{ $diproses }}
                    </p>
                </div>

                {{-- Selesai --}}
                <div class="bg-green-50 p-6 rounded-lg shadow border-l-4 border-green-500">
                    <h3 class="text-sm font-semibold text-green-700">
                        Selesai
                    </h3>

                    <p class="text-3xl font-bold text-green-600 mt-2">
                        {{ $selesai }}
                    </p>
                </div>

            </div>

            {{-- Tabel Pengaduan --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                <div class="p-6 overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-100">
                            <tr>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    No
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Pelapor
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Judul
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Kategori
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Status
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Tanggal
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    Aksi
                                </th>

                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @forelse($pengaduans as $pengaduan)

                            <tr>

                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $pengaduan->user->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $pengaduan->judul }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $pengaduan->kategori }}
                                </td>

                                <td class="px-6 py-4">

                                    @if($pengaduan->status == 'Menunggu')

                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Menunggu
                                    </span>

                                    @elseif($pengaduan->status == 'Diproses')

                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Diproses
                                    </span>

                                    @else

                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                        Selesai
                                    </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4">
                                    {{ $pengaduan->created_at->format('d M Y') }}
                                </td>

                                <td class="border px-4 py-2">

                                    <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}"
                                        style="background-color: blue;color: white; 
                                        padding: 8px 15px; border-radius: 5px; text-decoration: none;">

                                        Kelola

                                    </a>

                                </td>
                            </tr>

                            @empty

                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">

                                    Belum ada pengaduan.

                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>