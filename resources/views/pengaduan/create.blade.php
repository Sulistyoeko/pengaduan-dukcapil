@extends('layouts.app')
@section('title', 'Buat Pengaduan')
@section('content')
    <h1 class="text-2xl font-bold mb-6">Formulir Pengaduan</h1>
    <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data"
          class="bg-white border rounded-lg p-6 space-y-4 max-w-2xl">
        @csrf
        <div>
            <label class="block text-sm font-medium">Kategori Layanan</label>
            <select name="kategori_id" class="mt-1 w-full border rounded px-3 py-2">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium">Judul Pengaduan</label>
            <input type="text" name="judul" value="{{ old('judul') }}" class="mt-1 w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="mt-1 w-full border rounded px-3 py-2">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Nama Pelapor</label>
                <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor') }}" class="mt-1 w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">No. HP / WhatsApp</label>
                <input type="text" name="no_hp_pelapor" value="{{ old('no_hp_pelapor') }}" class="mt-1 w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">NIK (opsional)</label>
                <input type="text" name="nik_pelapor" value="{{ old('nik_pelapor') }}" class="mt-1 w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">Email (opsional)</label>
                <input type="email" name="email_pelapor" value="{{ old('email_pelapor') }}" class="mt-1 w-full border rounded px-3 py-2">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Lampiran (JPG/PNG/PDF, maks 5 file)</label>
            <input type="file" name="lampiran[]" multiple class="mt-1 w-full">
        </div>
        <button class="bg-blue-700 text-white px-5 py-2 rounded">Kirim Pengaduan</button>
    </form>
@endsection
