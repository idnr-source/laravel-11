@extends('layouts.main')

@section('title', 'Kontak')

@section('content')
<div class="max-w-5xl mx-auto mt-12 p-6">

    <!-- Judul -->
    <h2 class="text-3xl font-bold text-yellow-400 text-center mb-4">
        Hubungi Kami
    </h2>

    <p class="text-center text-gray-400 mb-12">
        Ada pertanyaan, saran, atau ingin bekerja sama? Kirim pesanmu di sini 🌟
    </p>

    <div class="grid md:grid-cols-2 grid-cols-1 gap-10">

        <!-- INFORMASI KONTAK -->
        <div class="space-y-6">

            <div class="bg-gray-800 rounded-xl shadow-lg shadow-gray-900/40 
                        p-7 transform hover:scale-[1.02] transition-all duration-700 ease-out 
                        hover:shadow-2xl hover:shadow-yellow-500/20">

                <h3 class="text-xl font-semibold text-yellow-400 mb-4">Informasi Kontak</h3>

                <div class="space-y-5">

                    <!-- Website -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-gray-900 flex items-center justify-center text-yellow-400 text-xl shadow-md">
                            🌐
                        </div>
                        <div>
                            <p class="text-gray-300 font-medium">Website</p>
                            <p class="text-gray-400 text-sm">www.indraweb.com</p>
                        </div>
                    </div>

                    <!-- Telepon -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-gray-900 flex items-center justify-center text-yellow-400 text-xl shadow-md">
                            📞
                        </div>
                        <div>
                            <p class="text-gray-300 font-medium">Telepon</p>
                            <p class="text-gray-400 text-sm">+62 812 1234 5678</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-gray-900 flex items-center justify-center text-yellow-400 text-xl shadow-md">
                            📧
                        </div>
                        <div>
                            <p class="text-gray-300 font-medium">Email</p>
                            <p class="text-gray-400 text-sm">support@indraweb.com</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- FORM KONTAK -->
        <div class="bg-gray-800 rounded-xl shadow-lg shadow-gray-900/40 
                    p-7 transform hover:scale-[1.02] transition-all duration-700 ease-out 
                    hover:shadow-2xl hover:shadow-yellow-500/20">

            <h3 class="text-xl font-semibold text-yellow-400 mb-4">
                Kirim Pesan
            </h3>

            <form action="#" method="POST" class="space-y-6">
                @csrf

                <!-- Input -->
                <div>
                    <label class="block text-gray-300 mb-1">Nama</label>
                    <input type="text" class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 
                           text-gray-200 outline-none focus:ring-2 focus:ring-yellow-400 transition">
                </div>

                <div>
                    <label class="block text-gray-300 mb-1">Email</label>
                    <input type="email" class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 
                           text-gray-200 outline-none focus:ring-2 focus:ring-yellow-400 transition">
                </div>

                <div>
                    <label class="block text-gray-300 mb-1">Pesan</label>
                    <textarea rows="4"
                        class="w-full p-3 rounded-xl bg-gray-900 border border-gray-700 
                        text-gray-200 outline-none focus:ring-2 focus:ring-yellow-400 transition"></textarea>
                </div>

                <!-- Tombol -->
                <button class="w-full py-3 rounded-xl bg-yellow-500 hover:bg-yellow-400 text-black font-semibold 
                               shadow-md shadow-yellow-500/40 transition">
                    Kirim Pesan
                </button>

            </form>

        </div>

    </div>

</div>
@endsection
