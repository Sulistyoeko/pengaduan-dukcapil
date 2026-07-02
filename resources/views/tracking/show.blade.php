@extends('layouts.app')
@section('title', 'Detail Pengaduan')
@section('content')
    @php
        $colors = [
            'gray'   => 'bg-gray-100 text-gray-700',
            'blue'   => 'bg-blue-100 text-blue-700',
            'yellow' => 'bg-yellow-100 text-yellow-700',
            'green'  => 'bg-green-100 text-green-700',
            'red'    => 'bg-red-100 text-red-700',
        ];
    @endphp
    <div class="max-w-3xl mx-auto">
        <div class="bg-white border rounded-lg p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">Kode Tiket</p>
                    <p class="text-xl font-bold">{{ $pengaduan->kode_tiket }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-sm {{ $colors[$pengaduan->status->color()] }}">
                    {{ $pengaduan->status->label() }}
                </span>
            </div>
            <hr class="my-4">
            <dl class="grid sm:grid-cols-2 gap-3 text-sm">
                <div><dt class="text-gray-500">Kategori</dt><dd class="font-medium">{{ $pengaduan->kategori->nama }}</dd></div>
                <div><dt class="text-gray-500">Tanggal</dt><dd class="font-medium">{{ $pengaduan->tanggal_pengaduan?->format('d M Y H:i') }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-gray-500">Judul</dt><dd class="font-medium">{{ $pengaduan->judul }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-gray-500">Deskripsi</dt><dd>{{ $pengaduan->deskripsi }}</dd></div>
            </dl>
        </div>

        <h2 class="text-lg font-bold mt-8 mb-3">Riwayat / Tracking Status</h2>
        <ol class="relative border-l-2 border-blue-200 ml-3">
            @forelse ($pengaduan->riwayatStatus as $r)
                <li class="mb-6 ml-6">
                    <span class="absolute -left-2 w-4 h-4 rounded-full bg-blue-600"></span>
                    <p class="font-semibold">{{ $r->status->label() }}</p>
                    <p class="text-xs text-gray-500">{{ $r->created_at->format('d M Y H:i') }}</p>
                    @if ($r->keterangan)
                        <p class="text-sm text-gray-600 mt-1">{{ $r->keterangan }}</p>
                    @endif
                </li>
            @empty
                <li class="ml-6 text-gray-500">Belum ada riwayat.</li>
            @endforelse
        </ol>

        @if ($pengaduan->status->value === 'selesai' && ! $pengaduan->feedback)
            <div class="bg-white border rounded-lg p-6 mt-6">
                <h3 class="font-bold mb-3">Beri Penilaian Layanan</h3>
                <form method="POST" action="{{ route('tracking.feedback', $pengaduan->kode_tiket) }}" class="space-y-3">
                    @csrf
                    <select name="rating" class="border rounded px-3 py-2">
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}">{{ $i }} Bintang</option>
                        @endfor
                    </select>
                    <textarea name="komentar" rows="2" class="w-full border rounded px-3 py-2" placeholder="Komentar (opsional)"></textarea>
                    <button class="bg-blue-700 text-white px-4 py-2 rounded">Kirim Penilaian</button>
                </form>
            </div>
        @endif
    </div>
@endsection
