<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Pengaduan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <h3 class="text-2xl font-bold mb-4">
                    {{ $pengaduan->judul }}
                </h3>

                <div class="mb-4">
                    <strong>Pelapor:</strong>
                    {{ $pengaduan->user?->name ?? 'User tidak ditemukan' }}
                </div>

                <div class="mb-4">
                    <strong>Kategori:</strong>
                    {{ $pengaduan->kategori }}
                </div>

                <div class="mb-4">
                    <strong>Deskripsi:</strong>
                    <div class="mt-2 p-4 bg-gray-100 rounded">
                        {{ $pengaduan->deskripsi }}
                    </div>
                </div>

                <hr class="my-6">

                <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Status
                        </label>

                        <select name="status"
                            class="w-full border rounded px-3 py-2">

                            <option value="Menunggu"
                                {{ $pengaduan->status == 'Menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>

                            <option value="Diproses"
                                {{ $pengaduan->status == 'Diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option value="Selesai"
                                {{ $pengaduan->status == 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>

                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">
                            Tanggapan Admin
                        </label>

                        <textarea name="tanggapan"
                            rows="5"
                            class="w-full border rounded px-3 py-2">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                    </div>

                    <button type="submit"
                        style="background-color:#2563eb;color:white;padding:10px 20px;border-radius:5px;">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.pengaduan.index') }}"
                        style="background-color:#6b7280;color:white;padding:10px 20px;border-radius:5px;text-decoration:none;margin-left:10px;">
                        Kembali
                    </a>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>