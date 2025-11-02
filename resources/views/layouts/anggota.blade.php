<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggota - @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --accent: #facc15; 
            --bg-dark: #0f0f0f;
            --bg-soft: rgba(255,255,255,0.04);
            --text-muted: #aaa;
        }

        body {
            background: var(--bg-dark);
            color: white;
        }


        .sidebar {
            width: 250px;
            background: rgba(20,20,20,0.95);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            border-radius: 8px;
            color: var(--text-muted);
            transition: .2s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.05);
            color: var(--accent);
        }

        .sidebar a.active {
            background: rgba(250,204,21,0.15);
            color: var(--accent);
        }

        .navbar {
            height: 60px;
            background: rgba(20,20,20,0.75);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .content-wrapper {
            margin-left: 250px;
            padding: 30px;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar fixed top-0 left-0 h-full p-6">

        <h2 class="text-xl font-bold mb-6 text-yellow-400">Anggota Panel</h2>

        <nav class="space-y-2">
            <a href="{{ route('anggota.dashboard') }}"
               class="{{ request()->is('anggota/dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>

            <a href="{{ route('anggota.profile') }}"
               class="{{ request()->is('anggota/profile') ? 'active' : '' }}">
                🧑 Profil
            </a>

            <a href="{{ route('anggota.riwayat') }}"
               class="{{ request()->is('anggota/riwayat') ? 'active' : '' }}">
                📜 Riwayat
            </a>

            <a href="{{ route('anggota.pengaturan') }}"
               class="{{ request()->is('anggota/pengaturan') ? 'active' : '' }}">
                ⚙️ Pengaturan
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="mt-4 w-full text-left text-red-400 hover:text-red-300 transition">
                    🚪 Keluar
                </button>
            </form>
        </nav>
    </aside>

    <!-- NAVBAR -->
    <header class="navbar fixed top-0 right-0 left-[250px] flex items-center px-6 justify-between">
        <h1 class="font-semibold text-lg">@yield('title')</h1>

        <div class="flex items-center gap-4">
            <p class="text-sm text-gray-400">
                {{ Auth::user()->name ?? 'Pengguna' }}
            </p>
            <span class="text-yellow-400">●</span>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="content-wrapper mt-[60px]">
        @yield('content')
    </main>

</body>
</html>
