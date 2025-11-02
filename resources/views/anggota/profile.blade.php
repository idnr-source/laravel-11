@extends('layouts.anggota')

@section('title', 'Profil Anggota')

@section('content')
<div class="max-w-4xl mx-auto mt-12 p-6">

    <h2 class="text-3xl font-bold text-yellow-400 mb-6">
        Profil Saya
    </h2>

    <div class="bg-gray-800 dark:bg-gray-700 p-7 rounded-xl shadow-lg">

        <div class="space-y-5">

            <div>
                <p class="text-gray-400 text-sm">Nama Lengkap</p>
                <p class="text-gray-200 text-lg font-semibold">Nama Pengguna</p>
            </div>

            <div>
                <p class="text-gray-400 text-sm">Email</p>
                <p class="text-gray-200 text-lg font-semibold">user@example.com</p>
            </div>

            <div>
                <p class="text-gray-400 text-sm">Tanggal Bergabung</p>
                <p class="text-gray-200 text-lg font-semibold">12 Januari 2025</p>
            </div>

        </div>

    </div>

</div>
@endsection
