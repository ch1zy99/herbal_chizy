@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    @if(session('error'))
    <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg" role="alert">
        <p class="text-sm">{{ session('error') }}</p>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-emerald-500 px-6 py-5 text-white text-center">
            <h1 class="text-2xl font-bold">Pembayaran QRIS</h1>
            <p class="text-sm opacity-90 mt-1">Kode Pesanan: {{ $pesanan->merchant_ref }}</p>
        </div>

        <div class="px-6 py-5 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Ringkasan Pesanan</h2>
            <div class="space-y-2 text-sm text-gray-600">
                <div class="flex justify-between"><span>Produk</span><span class="font-medium text-gray-800">{{ $pesanan->produk->nama ?? '-' }}</span></div>
                <div class="flex justify-between"><span>Jumlah</span><span class="font-medium text-gray-800">{{ $pesanan->jumlah }} pcs</span></div>
                <div class="flex justify-between"><span>Nama Pembeli</span><span class="font-medium text-gray-800">{{ $pesanan->nama_pembeli }}</span></div>
                <div class="flex justify-between"><span>Metode Pembayaran</span><span class="font-medium text-gray-800">QRIS</span></div>
                <div class="flex justify-between pt-3 border-t border-gray-100 text-base"><span class="font-semibold text-gray-700">Total Bayar</span><span class="font-bold text-green-600">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span></div>
            </div>
        </div>

        <div class="px-6 py-8 text-center">
            <p class="text-gray-700 font-medium mb-1">Scan QRIS di bawah ini untuk membayar</p>
            <p class="text-sm text-gray-500 mb-6">a.n. {{ $qrisNama }}</p>

            <div class="inline-block p-4 bg-white border-4 border-green-500 rounded-2xl shadow-md">
                <img src="{{ asset($qrisPath) }}" alt="QRIS {{ $qrisNama }}" class="mx-auto w-64 h-64 sm:w-80 sm:h-80 object-contain" onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';">
            </div>

            <p class="text-xs text-gray-500 mt-4 max-w-md mx-auto">{{ config('payment.qris_note') }}</p>

            <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('qris.unduh') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-md shadow-sm text-base font-medium text-white bg-green-600 hover:bg-green-700 transition-all duration-300 transform hover:scale-[1.02]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" /></svg>
                    Unduh Foto QRIS
                </a>

                <a href="{{ asset($qrisPath) }}" download="QRIS-Chizy-Herbal" class="inline-flex items-center justify-center px-6 py-3 rounded-md border border-green-600 text-base font-medium text-green-700 bg-white hover:bg-green-50 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /></svg>
                    Simpan ke Galeri
                </a>
            </div>
        </div>

        <div class="px-6 pb-6">
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                <h3 class="font-semibold text-green-800 mb-2">Cara Pembayaran</h3>
                <ol class="list-decimal list-inside text-sm text-green-700 space-y-1">
                    <li>Unduh atau screenshot foto QRIS di atas.</li>
                    <li>Buka aplikasi mobile banking / e-wallet Anda, pilih menu QRIS atau Scan.</li>
                    <li>Scan langsung atau unggah foto QRIS dari galeri.</li>
                    <li>Bayar tepat sejumlah <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>.</li>
                    <li>Klik tombol <em>Saya Sudah Bayar</em> di bawah, lalu kirim bukti transfer ke admin.</li>
                </ol>
            </div>
        </div>

        <div class="px-6 pb-8">
            @if($pesanan->status === \App\Models\Pesanan::STATUS_PENDING)
            <form action="{{ route('pembayaran.konfirmasi', ['id' => $pesanan->id]) }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-6 py-3 rounded-md shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Saya Sudah Bayar
                </button>
            </form>
            @else
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg text-sm text-blue-700">Status pesanan: <strong>{{ $pesanan->status_label }}</strong></div>
            @endif

            <a href="{{ route('home') }}" class="block text-center text-sm text-gray-500 hover:text-gray-700 mt-4">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
