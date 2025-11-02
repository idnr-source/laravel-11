@extends('layouts.anggota')

@section('title', 'Dashboard Anggota')

@section('content')
<div class="max-w-6xl mx-auto mt-12 p-6">

    <h2 class="text-3xl font-bold text-yellow-400 mb-6">
        Dashboard Anggota
    </h2>

    <div class="grid md:grid-cols-3 gap-6">

        <!-- CARD 1 -->
        <div class="bg-gray-800 dark:bg-gray-700 p-6 rounded-xl shadow-lg hover:scale-[1.02] transition duration-300">
            <h3 class="text-xl font-semibold text-yellow-400 mb-3">Profil</h3>
            <p class="text-gray-400 mb-4">Lihat & kelola informasi akunmu.</p>
            <a href="/anggota/profile"
               class="text-yellow-400 hover:underline">Lihat Profil →</a>
        </div>

        <!-- CARD 2 -->
        <div class="bg-gray-800 dark:bg-gray-700 p-6 rounded-xl shadow-lg hover:scale-[1.02] transition duration-300">
            <h3 class="text-xl font-semibold text-yellow-400 mb-3">Riwayat Aktivitas</h3>
            <p class="text-gray-400 mb-4">Pantau apa saja yang sudah kamu lakukan.</p>
            <a href="/anggota/riwayat"
               class="text-yellow-400 hover:underline">Lihat Riwayat →</a>
        </div>

        <!-- CARD 3 -->
        <div class="bg-gray-800 dark:bg-gray-700 p-6 rounded-xl shadow-lg hover:scale-[1.02] transition duration-300">
            <h3 class="text-xl font-semibold text-yellow-400 mb-3">Pengaturan Akun</h3>
            <p class="text-gray-400 mb-4">Atur preferensi akunmu di sini.</p>
            <a href="/anggota/pengaturan"
               class="text-yellow-400 hover:underline">Buka Pengaturan →</a>
        </div>

    </div>

</div>
@endsection
