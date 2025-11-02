@extends('layouts.main')

@section('title', 'Masuk')

@section('content')

<div class="flex justify-center items-center py-20">

    <div id="loginCard"
         class="w-full max-w-md p-10 rounded-2xl shadow-xl backdrop-blur-2xl transition-all opacity-0 translate-y-6
                hover:shadow-yellow-500/20 hover:border-yellow-400/40"
         style="background: rgba(15, 15, 15, 0.55); border: 1px solid rgba(255,255,255,0.08);">

        <!-- Judul -->
        <h2 class="text-3xl font-bold text-center mb-3" style="color: var(--accent);">
            Selamat Datang 👋
        </h2>

        <p class="text-center mb-8" style="color: var(--muted);">
            Login terlebih dahulu untuk melanjutkan
        </p>

<!-- FORM -->
<form action="{{ route('masuk.proses') }}" method="POST" class="space-y-6">
    @csrf

    <!-- Email -->
    <div>
        <label class="block text-gray-300 mb-1">Email</label>
                        <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-lg">📧</span>
        <input name="email" type="email"
               class="w-full p-3 pl-12 rounded-xl bg-gray-900 border border-gray-700 text-gray-200
                      outline-none focus:ring-2 focus:ring-yellow-400 transition"
               placeholder="Masukkan email">
    </div>

    <!-- Password -->
    <div>
        <label class="block text-gray-300 mb-1">Password</label>
                    <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-lg">🔒</span>
        <input name="password" id="password" type="password"
               class="w-full p-3 pl-12 rounded-xl bg-gray-900 border border-gray-700 text-gray-200
                      outline-none focus:ring-2 focus:ring-yellow-400 transition"
               placeholder="Masukkan password">
                                 <button type="button" onclick="togglePass()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-yellow-300 transition">
                        👁️
                    </button>
    </div>

    <!-- Error message -->
    @if(session('error'))
        <p class="text-red-400 text-center">{{ session('error') }}</p>
    @endif

    <!-- Tombol -->
    <button type="submit"
            class="w-full py-3 rounded-xl font-semibold text-black
                   hover:brightness-110 transition"
            style="background: var(--accent);">
        Masuk
    </button>
</form>

    </div>
</div>

<script>
// Fade-up animation
window.addEventListener("DOMContentLoaded", () => {
    const card = document.getElementById("loginCard");
    setTimeout(() => {
        card.classList.remove("opacity-0", "translate-y-6");
    }, 100);
});

function togglePass() {
    const input = document.getElementById('password');
    input.type = input.type === "password" ? "text" : "password";
}
</script>

@endsection
