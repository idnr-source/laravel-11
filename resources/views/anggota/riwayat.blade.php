@extends('layouts.anggota')

@section('title', 'Riwayat Aktivitas')

@section('content')
<div class="max-w-5xl mx-auto mt-12 p-6">

    <h2 class="text-3xl font-bold text-yellow-400 mb-6">
        Riwayat Aktivitas
    </h2>

    <div class="bg-gray-800 dark:bg-gray-700 p-7 rounded-xl shadow-lg">

        <ul class="space-y-4">

            <li class="border-b border-gray-700 pb-4">
                <p class="text-gray-200 font-medium">Melakukan login</p>
                <p class="text-gray-400 text-sm">Hari ini • 14:32</p>
            </li>

            <li class="border-b border-gray-700 pb-4">
                <p class="text-gray-200 font-medium">Mengubah profil</p>
                <p class="text-gray-400 text-sm">Kemarin • 18:20</p>
            </li>

            <li>
                <p class="text-gray-200 font-medium">Membuat pesan baru</p>
                <p class="text-gray-400 text-sm">2 hari lalu • 09:12</p>
            </li>

        </ul>

    </div>

</div>
@endsection
