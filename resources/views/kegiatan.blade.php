@extends('layouts.main')

@section('title', 'Kegiatan')

@section('content')
<div class="max-w-6xl mx-auto mt-10 p-6">
    <h2 class="text-3xl font-bold text-yellow-400 mb-6 text-center">
        Kegiatan Kelas XI TJKT
    </h2>

    <p class="text-center text-gray-400 mb-10">
        Dokumentasi dan cerita kegiatan seru bersama teman-teman XI TJKT 💫
    </p>

    <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-8">
        <!-- Card 1 -->
        <div class="bg-gray-800 rounded-xl shadow-lg shadow-gray-900/40 overflow-hidden 
                    transform hover:scale-[1.03] transition-all duration-700 ease-out hover:shadow-2xl hover:shadow-yellow-500/20">
            <img src="https://source.unsplash.com/600x400/?classroom,student" class="w-full h-48 object-cover" alt="Kegiatan 1">
            <div class="p-5">
                <h3 class="text-xl font-semibold text-yellow-400">Praktik Jaringan LAN</h3>
                <p class="text-gray-300 mt-2 text-sm leading-relaxed">
                    Kegiatan belajar membuat jaringan LAN menggunakan switch dan kabel UTP.
                </p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-gray-800 rounded-xl shadow-lg shadow-gray-900/40 overflow-hidden 
                    transform hover:scale-[1.03] transition-all duration-700 ease-out hover:shadow-2xl hover:shadow-yellow-500/20">
            <img src="https://source.unsplash.com/600x400/?computer,network" class="w-full h-48 object-cover" alt="Kegiatan 2">
            <div class="p-5">
                <h3 class="text-xl font-semibold text-yellow-400">Pelatihan Linux Dasar</h3>
                <p class="text-gray-300 mt-2 text-sm leading-relaxed">
                    Siswa mempelajari dasar perintah Linux dan cara mengatur server lokal.
                </p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-gray-800 rounded-xl shadow-lg shadow-gray-900/40 overflow-hidden 
                    transform hover:scale-[1.03] transition-all duration-700 ease-out hover:shadow-2xl hover:shadow-yellow-500/20">
            <img src="https://source.unsplash.com/600x400/?teamwork,students" class="w-full h-48 object-cover" alt="Kegiatan 3">
            <div class="p-5">
                <h3 class="text-xl font-semibold text-yellow-400">Proyek Website Sekolah</h3>
                <p class="text-gray-300 mt-2 text-sm leading-relaxed">
                    Kolaborasi membuat website sekolah menggunakan HTML, CSS, dan Laravel.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
