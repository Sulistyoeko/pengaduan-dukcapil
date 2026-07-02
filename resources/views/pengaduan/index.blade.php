@php
    use Illuminate\Support\Str;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Pengaduan Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Success --}}
            @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
            @endif

            {{-- Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                <div class="bg-yellow-100 p-6 rounded-lg shadow">
                    <h3 class="text-3xl font-bold text-yellow-700">
                        {{ $pengaduans->where('status', 'Menunggu')->count() }}
                    </h3>

                    <p class="text-gray-700 mt-2">
                        Pengaduan Menunggu
                    </p>
                </div>

                <div class="bg-blue-100 p-6 rounded-lg shadow">
                    <h3 class="text-3xl font-bold text-blue-700">
                        {{ $pengaduans->where('status', 'Diproses')->count() }}
                    </h3>

                    <p class="text-gray-700 mt-2">
                        Pengaduan Diproses
                    </p>
                </div>

                <div class="bg-green-100 p-6 rounded-lg shadow">
                    <h3 class="text-3xl font-bold text-green-700">
                        {{ $pengaduans->where('status', 'Selesai')->count() }}
                    </h3>

                    <p class="text-gray-700 mt-2">
                        Pengaduan Selesai
                    </p>
                </div>

            </div>

            {{-- Tombol Tambah --}}
            <div class="mb-6">
                <a href="{{ route('pengaduan.create') }}"
                    style="background:#2563eb;color:white;padding:12px 20px;text-decoration:none;border-radius:8px;">

                    + Buat Pengaduan

                </a>
            </div>

            {{-- Tabel --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">No</th>
                                <th class="px-6 py-3">Judul</th>
                                <th class="px-6 py-3">Kategori</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Tanggapan Admin</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @forelse($pengaduans as $pengaduan)

                            <tr>

                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $pengaduan->judul }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $pengaduan->kategori }}
                                </td>

                                <td class="px-6 py-4">

                                    @if($pengaduan->status == 'Menunggu')

                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-sm">
                                        Menunggu
                                    </span>

                                    @elseif($pengaduan->status == 'Diproses')

                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-sm">
                                        Diproses
                                    </span>

                                    @else

                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">
                                        Selesai
                                    </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4">

                                    @if($pengaduan->tanggapan)

                                    <div class="bg-green-50 border-l-4 border-green-500 p-3 rounded max-w-xs">
                                        <p class="text-sm text-gray-700">
                                            {{ Str::limit($pengaduan->tanggapan, 50) }}
                                        </p>
                                    </div>

                                    @else

                                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-3 rounded">
                                        <p class="text-sm text-gray-500">
                                            Belum ada tanggapan
                                        </p>
                                    </div>

                                    @endif

                                </td>

                                <td class="px-6 py-4">
                                    {{ $pengaduan->created_at->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4 text-center">

                                    <a href="{{ route('pengaduan.show', $pengaduan->id) }}"
                                        class="inline-flex items-center px-3 py-2 bg-green-600 rounded-md text-white hover:bg-green-700">

                                        Detail

                                    </a>

                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="6" class="px-6 py-6 text-center text-gray-500">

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