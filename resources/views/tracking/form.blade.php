@extends('layouts.app')
@section('title', 'Lacak Pengaduan')
@section('content')
    <div class="max-w-md mx-auto bg-white border rounded-lg p-6">
        <h1 class="text-xl font-bold mb-4">Lacak Status Pengaduan</h1>
        <form method="POST" action="{{ route('tracking.cek') }}" class="space-y-3">
            @csrf
            <input type="text" name="kode_tiket" placeholder="Contoh: PGD-20260101-0001"
                   class="w-full border rounded px-3 py-2" value="{{ old('kode_tiket') }}">
            <button class="w-full bg-blue-700 text-white px-4 py-2 rounded">Lacak</button>
        </form>
    </div>
@endsection
