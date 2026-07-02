@extends('layouts.app')
@section('title', 'Login Petugas')
@section('content')
    <div class="max-w-md mx-auto bg-white border rounded-lg p-6">
        <h1 class="text-xl font-bold mb-4">Login Petugas / Admin</h1>
        <form method="POST" action="{{ route('login') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="mt-1 w-full border rounded px-3 py-2" required autofocus>
            </div>
            <div>
                <label class="block text-sm font-medium">Password</label>
                <input type="password" name="password"
                       class="mt-1 w-full border rounded px-3 py-2" required>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember"> Ingat saya
            </label>
            <button class="w-full bg-blue-700 text-white px-4 py-2 rounded">Masuk</button>
        </form>
        <p class="text-xs text-gray-500 mt-4">Akun contoh: <b>admin@disdukcapil.test</b> / <b>password</b></p>
    </div>
@endsection
