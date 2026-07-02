@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        @foreach (['total' => 'Total', 'menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $key => $label)
            <div class="bg-white border rounded-lg p-4 text-center">
                <p class="text-3xl font-bold text-blue-700">{{ $statistik[$key] }}</p>
                <p class="text-sm text-gray-500">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="text-lg font-bold mt-8 mb-3">Pengaduan Terbaru</h2>
    <div class="bg-white border rounded-lg overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-4 py-2">Kode Tiket</th>
                    <th class="px-4 py-2">Judul</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($terbaru as $p)
                    <tr class="border-t">
                        <td class="px-4 py-2 font-mono">{{ $p->kode_tiket }}</td>
                        <td class="px-4 py-2">{{ $p->judul }}</td>
                        <td class="px-4 py-2">{{ $p->kategori->nama }}</td>
                        <td class="px-4 py-2">{{ $p->status->label() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
