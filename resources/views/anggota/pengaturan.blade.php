@extends('layouts.anggota')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="max-w-4xl mx-auto mt-12 p-6">

    <h2 class="text-3xl font-bold text-yellow-400 mb-6">
        Pengaturan Akun
    </h2>

    <div class="bg-gray-800 dark:bg-gray-700 p-7 rounded-xl shadow-lg space-y-6">

        <div>
            <h3 class="text-xl font-semibold text-yellow-400 mb-3">
                Ubah Password
            </h3>

            <form class="space-y-4">
                <input type="password" placeholder="Password lama"
                       class="w-full p-3 bg-gray-900 border border-gray-700 text-gray-200 rounded-xl">

                <input type="password" placeholder="Password baru"
                       class="w-full p-3 bg-gray-900 border border-gray-700 text-gray-200 rounded-xl">

                <button class="py-3 px-5 bg-yellow-500 hover:bg-yellow-400 text-black rounded-xl font-semibold">
                    Simpan
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
