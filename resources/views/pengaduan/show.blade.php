<div class="mt-6">
    <h4 class="font-semibold text-lg mb-2">
        Status Pengaduan
    </h4>

    @if($pengaduan->status == 'Menunggu')

    <span class="px-3 py-2 rounded-full bg-yellow-100 text-yellow-800">
        Menunggu
    </span>

    @elseif($pengaduan->status == 'Diproses')

    <span class="px-3 py-2 rounded-full bg-blue-100 text-blue-800">
        Diproses
    </span>

    @else

    <span class="px-3 py-2 rounded-full bg-green-100 text-green-800">
        Selesai
    </span>

    @endif
</div>

<div class="mt-6">
    <h4 class="font-semibold text-lg mb-2">
        Tanggapan Admin Dukcapil
    </h4>

    @if($pengaduan->tanggapan)

    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
        {{ $pengaduan->tanggapan }}
    </div>

    @else

    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
        Belum ada tanggapan dari admin.
    </div>

    @endif
</div>