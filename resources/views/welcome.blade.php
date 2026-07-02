@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
    <div class="text-center py-10">
        <h1 class="text-3xl font-bold text-blue-800">Layanan Pengaduan DISDUKCAPIL Kota Semarang</h1>
        <p class="mt-3 text-gray-600">Sampaikan keluhan layanan kependudukan Anda dan pantau penanganannya secara online.</p>
        <div class="mt-6 space-x-3">
            <a href="{{ route('pengaduan.create') }}" class="inline-block bg-blue-700 text-white px-5 py-3 rounded-lg">Buat Pengaduan</a>
            <a href="{{ route('tracking.form') }}" class="inline-block bg-white border border-blue-700 text-blue-700 px-5 py-3 rounded-lg">Lacak Status</a>
        </div>
    </div>
    <div class="grid sm:grid-cols-3 gap-4 mt-8">
        @foreach ($kategori as $k)
            <div class="bg-white border rounded-lg p-4">
                <h3 class="font-semibold text-blue-700">{{ $k->nama }}</h3>
                <p class="text-sm text-gray-500">{{ $k->deskripsi }}</p>
            </div>
        @endforeach
    </div>
@endsection
