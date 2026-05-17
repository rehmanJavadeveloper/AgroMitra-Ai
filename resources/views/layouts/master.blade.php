<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroMitra AI - Smart Farming Assistant</title>
    @vite(['resources/css/app.css'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 text-white">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-72 bg-gradient-to-b from-emerald-800 to-emerald-950 shadow-2xl flex flex-col">

        <!-- Logo -->
        <div class="p-6 border-b border-emerald-700">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-emerald-500 rounded-xl flex items-center justify-center text-2xl">
                    🌾
                </div>
                <div>
                    <h1 class="text-xl font-bold">AgroMitra AI</h1>
                    <p class="text-emerald-300 text-xs">Smart Farming Assistant</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4">
            <ul class="space-y-2">
                <li>
                    <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-700 text-white shadow-lg">
                        <span class="text-xl">📊</span>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/farms/create" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-800 text-emerald-100 transition-all">
                        <span class="text-xl">➕</span>
                        <span class="font-medium">Add Farm</span>
                    </a>
                </li>
                <li>
                    <a href="/farms" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-800 text-emerald-100 transition-all">
                        <span class="text-xl">🏡</span>
                        <span class="font-medium">My Farms</span>
                    </a>
                </li>
                <li>
                    <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-800 text-emerald-100 transition-all">
                        <span class="text-xl">🌤️</span>
                        <span class="font-medium">Weather</span>
                    </a>
                </li>
                <li>
                    <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-800 text-emerald-100 transition-all">
                        <span class="text-xl">🤖</span>
                        <span class="font-medium">AI Advice</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- User Section -->
        <div class="p-4 border-t border-emerald-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-900 text-red-300 transition-all">
                    <span class="text-xl">🚪</span>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col">

        <!-- Top Navbar -->
        <header class="bg-slate-800 border-b border-slate-700 px-8 py-4 flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold text-white">Dashboard</h2>
                <p class="text-slate-400 text-sm">Welcome back, {{ Auth::user()->name }}</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-white text-sm font-medium">{{ Auth::user()->name }}</p>
                    <p class="text-slate-400 text-xs">{{ Auth::user()->email }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center text-lg">
                    👤
                </div>
                <div id="connection-status" class="px-3 py-1.5 rounded-full bg-emerald-900 text-emerald-400 text-xs font-medium border border-emerald-700">
                    🟢 Online
                </div>
                <button onclick="toggleLanguage()" class="px-4 py-2 rounded-xl bg-slate-700 hover:bg-slate-600 text-white text-sm font-medium transition-all">
                    🌐 हिंदी
                </button>
            </div>

        </header>

        <!-- Content Area -->
        <div class="flex-1 p-8 overflow-y-auto">
            @yield('content')
        </div>

    </main>

</div>

<script>
let currentLang = 'en';

function toggleLanguage() {
    const button = event.target;
    currentLang = currentLang === 'en' ? 'hi' : 'en';

    if (currentLang === 'hi') {
        button.innerHTML = '🌐 English';
        document.documentElement.lang = 'hi';
    } else {
        button.innerHTML = '🌐 हिंदी';
        document.documentElement.lang = 'en';
    }
}

function updateConnectionStatus() {
    const statusDiv = document.getElementById('connection-status');
    if (navigator.onLine) {
        statusDiv.innerHTML = '🟢 Online';
        statusDiv.className = 'px-3 py-1.5 rounded-full bg-emerald-900 text-emerald-400 text-xs font-medium border border-emerald-700';
    } else {
        statusDiv.innerHTML = '🔴 Offline';
        statusDiv.className = 'px-3 py-1.5 rounded-full bg-red-900 text-red-400 text-xs font-medium border border-red-700';
    }
}

window.addEventListener('online', updateConnectionStatus);
window.addEventListener('offline', updateConnectionStatus);
updateConnectionStatus();
</script>

</body>
</html>
