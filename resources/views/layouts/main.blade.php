<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title') - Kelas XI TJKT</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  
  <style>
    :root {
      --bg: #f9f9f9;
      --panel: #ffffff;
      --text: #1a1a1a;
      --muted: #5f5f5f;
      --accent: #ffd54f;
      --card-bg: rgba(0,0,0,0.02);
      --shadow: rgba(0,0,0,0.05);
      --moon-glow: rgba(136,170,255,0.55);
    }

    html.dark {
      --bg: #1a1a1a;
      --panel: #2a2a2a;
      --text: #f0f0f0;
      --muted: #b0b0b0;
      --card-bg: rgba(255,255,255,0.02);
      --shadow: rgba(255,255,255,0.05);
    }

    body {
      background: var(--bg);
      color: var(--text);
      transition: background 0.6s ease, color 0.6s ease;
    }

    .site-header, .site-footer {
      background: var(--panel);
      box-shadow: 0 2px 4px var(--shadow);
      transition: background 0.6s ease, box-shadow 0.6s ease;
    }

    .muted { color: var(--muted); }
    .accent { color: var(--accent); }

    .btn-icon {
      font-size: 1.3rem;
      width: 38px;
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      box-shadow: 0 2px 6px var(--shadow);
      transition: all 0.4s ease;
    }

    .btn-icon.moon {
      background: #222;
      color: #f5f5f5;
      box-shadow: 0 0 12px var(--moon-glow),
                  0 0 22px var(--moon-glow);
    }

    html.dark .btn-icon.sun {
      background: var(--accent);
      color: #111;
      box-shadow: 0 2px 6px var(--shadow);
    }

    .btn-icon:hover {
      transform: scale(1.1);
      box-shadow: 0 0 18px var(--moon-glow);
    }

    .rotate {
      animation: spin 0.6s ease;
    }

    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(180deg); }
    }

    @keyframes fadeIn {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
  </style>

  <script>
    function setDarkMode(enabled) {
      const html = document.documentElement;
      const btn = document.getElementById('modeBtn');

      if (enabled) {
        html.classList.add('dark');
        localStorage.setItem('site-dark', '1');
        btn.textContent = '☀️'; 
        btn.classList.remove('moon');
        btn.classList.add('sun');
      } else {
        html.classList.remove('dark');
        localStorage.removeItem('site-dark');
        btn.textContent = '🌙'; 
        btn.classList.remove('sun');
        btn.classList.add('moon');
      }
    }

    function toggleMode() {
      const isDark = document.documentElement.classList.contains('dark');
      const btn = document.getElementById('modeBtn');
      btn.classList.add('rotate');
      setTimeout(() => btn.classList.remove('rotate'), 600);
      setDarkMode(!isDark);
    }

    document.addEventListener('DOMContentLoaded', function() {
      const pref = localStorage.getItem('site-dark');
      const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      const enabled = pref === '1' || (!pref && prefersDark);
      setDarkMode(enabled);
    });
  </script>
</head>

<body class="min-h-screen flex flex-col">

  <!-- Navbar -->
  <header class="site-header p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold accent flex items-center gap-2">
      XI TJKT
    </h1>
    <nav class="space-x-5 text-sm flex items-center">
      <a href="/" class="hover:text-yellow-400 transition">Beranda</a>
      <a href="/kegiatan" class="hover:text-yellow-400 transition">Kegiatan</a>
      <a href="/kontak" class="hover:text-yellow-400 transition">Kontak</a>
      <a href="/masuk" class="hover:text-yellow-400 transition">Masuk</a>

      <!-- Tombol Mode -->
      <button id="modeBtn" onclick="toggleMode()" class="ml-4 btn-icon moon" title="Ganti Mode">
        🌙
      </button>
    </nav>
  </header>

  <!-- Konten utama -->
  <main class="flex-1 p-8">
    @yield('content')
  </main>


</body>
</html>
