@extends('layouts.main')

@section('title', 'Beranda')

@section('content')
<div class="flex flex-col items-center justify-center text-center py-20 space-y-6">
    <h2 class="text-4xl md:text-5xl font-bold accent drop-shadow-lg">
        Selamat Datang di Website Kelas XI TJKT
    </h2>
    <p class="text-lg md:text-xl muted max-w-xl">
        Portal informasi, kegiatan, dan kebersamaan kelas XI TJKT — tempat berbagi cerita dan prestasi 🌟
    </p>

    <a href="/masuk"
        class="mt-4 inline-block bg-[#ffdf6b] text-gray-900 font-semibold px-6 py-3 rounded-xl shadow-md
        hover:scale-105 hover:shadow-lg hover:bg-[#ffe680] transition-all duration-300">
        Masuk Sebagai Anggota
    </a>
</div>
@endsection

