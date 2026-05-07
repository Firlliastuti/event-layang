<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ranking Juri</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-b from-sky-100 via-blue-50 to-green-50 overflow-x-hidden font-['Fredoka'] text-gray-800">

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">

    <div class="absolute top-10 right-10 w-32 h-32 bg-yellow-200/40 rounded-full blur-3xl"></div>

    <div class="absolute -top-20 -left-20 w-72 h-72 bg-sky-300/30 rounded-full blur-3xl"></div>

    <div class="absolute bottom-0 right-0 w-80 h-80 bg-green-200/30 rounded-full blur-3xl"></div>

    <div class="absolute top-24 left-10 text-4xl opacity-20 animate-bounce">☁️</div>
    <div class="absolute top-40 right-32 text-3xl opacity-20 animate-pulse">🪁</div>
    <div class="absolute bottom-20 left-1/3 text-2xl opacity-20 animate-bounce">☁️</div>

</div>

<div class="min-h-screen relative z-10">


<!-- NAVBAR -->
<nav class="sticky top-0 z-50
            bg-white/70
            backdrop-blur-xl
            border-b border-white/50
            shadow-[0_8px_30px_rgba(0,0,0,0.06)]">

    <div class="max-w-7xl mx-auto px-4 md:px-8 py-4 flex items-center justify-between">

        <div>
            <h1 class="font-bold text-lg md:text-xl text-[#1a1a2e]">
                Hello, {{ auth()->user()->name }} 👋
            </h1>

            <p class="text-sm text-gray-500">
                Welcome back judge panel
            </p>
        </div>

        <div class="flex items-center gap-2 md:gap-3">

            <!-- HOME -->
            <a href="/juri"
               class="px-4 py-2 rounded-full text-sm font-semibold text-gray-600 hover:bg-black/5 transition">
               Home
            </a>

            <!-- RANKING ACTIVE -->
            <a href="/juri/ranking"
               class="px-4 py-2 rounded-full bg-[#1a1a2e] text-white text-sm font-semibold">
               Ranking
            </a>

            <!-- LOGOUT -->
            <form action="/logout" method="POST">
                @csrf

                <button class="px-5 py-2 rounded-full bg-red-500 text-white text-sm font-semibold hover:opacity-90 transition">
                    Logout
                </button>
            </form>

        </div>

    </div>

</nav>
<!-- CONTENT -->
<div class="max-w-6xl mx-auto px-5 py-8 space-y-8">

    <!-- HEADER -->
    <div class="space-y-2">

        <h1 class="text-3xl font-bold flex items-center gap-2">
            🏆 Ranking Lomba
        </h1>

        <p class="text-gray-500 text-sm">
            Pilih lomba untuk melihat ranking peserta berdasarkan hasil penilaian juri.
        </p>

    </div>

    <!-- GRID -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach($competitions as $item)

        <a href="/juri/ranking/{{ $item->id }}" class="group">

            <div class="relative overflow-hidden rounded-3xl bg-white/55 backdrop-blur-xl border border-white/60 shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-2 hover:shadow-[0_15px_40px_rgba(0,0,0,0.12)] transition duration-300">

                <!-- TOP BAR -->
                <div class="h-2 bg-gradient-to-r from-sky-400 via-blue-400 to-green-300"></div>

                <!-- CARD BODY -->
                <div class="p-5 space-y-4 relative z-10">

                    <!-- ICON -->
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-sky-100 to-blue-100 flex items-center justify-center text-2xl shadow-inner">
                        🪁
                    </div>

                    <!-- TITLE -->
                    <div>
                        <h3 class="font-bold text-lg text-gray-800 line-clamp-1">
                            {{ $item->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            📅 {{ $item->start_date }}
                        </p>
                    </div>

                    <!-- STATUS -->
                    <div class="flex items-center justify-between pt-2">

                        @if($item->is_published)

                        <span class="text-xs font-semibold bg-green-100 text-green-700 px-4 py-1.5 rounded-full">
                            Published
                        </span>

                        @else

                        <span class="text-xs font-semibold bg-yellow-100 text-yellow-700 px-4 py-1.5 rounded-full">
                            Draft
                        </span>

                        @endif

                        <span class="text-sm font-semibold text-blue-500 group-hover:translate-x-1 transition">
                            →
                        </span>

                    </div>

                </div>

                <!-- HOVER GLOW -->
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-300 bg-gradient-to-br from-sky-200/20 via-blue-200/10 to-green-200/20"></div>

            </div>

        </a>

        @endforeach

    </div>

</div>

</div>

</body>
</html>