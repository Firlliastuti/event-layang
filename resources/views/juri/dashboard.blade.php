<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Juri Dashboard</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 overflow-x-hidden font-sans">

<!-- BACKGROUND GLOW -->
<div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute w-[500px] h-[500px] bg-purple-300 blur-3xl opacity-30 top-[-100px] left-[-100px]"></div>
    <div class="absolute w-[400px] h-[400px] bg-blue-300 blur-3xl opacity-30 bottom-[-100px] right-[-100px]"></div>
</div>

<div class="min-h-screen">

<!-- NAVBAR -->
<div class="flex justify-between items-center px-10 py-6">

    <div class="text-xl font-semibold">
        Hello, {{ auth()->user()->name }} 👋
    </div>

    <div class="flex items-center gap-6 text-sm">

        <a href="/juri" class="font-semibold text-black">Home</a>

        <a href="/juri/ranking" class="text-gray-600 hover:text-black">
            Ranking
        </a>

        <form action="/logout" method="POST">
            @csrf
            <button class="px-5 py-2 bg-black text-white rounded-full hover:scale-105 transition">
                Logout
            </button>
        </form>

    </div>

</div>

<!-- CONTENT -->
<div class="px-10 pb-10 space-y-10">

<!-- STATS -->
<div class="grid md:grid-cols-5 gap-6">

    <div class="card text-center">
        <div class="text-xl">👥</div>
        <div class="text-2xl font-bold">{{ $totalPeserta }}</div>
        <div class="text-xs text-gray-600">Peserta</div>
    </div>

    <div class="card text-center">
        <div class="text-xl">📁</div>
        <div class="text-2xl font-bold">{{ $totalKarya }}</div>
        <div class="text-xs text-gray-600">Karya</div>
    </div>

    <div class="card text-center">
        <div class="text-xl">🏆</div>
        <div class="text-2xl font-bold">{{ $totalLomba }}</div>
        <div class="text-xs text-gray-600">Lomba</div>
    </div>

    <div class="card text-center text-green-600">
        <div class="text-xl">✅</div>
        <div class="text-2xl font-bold">{{ $sudahDinilai }}</div>
        <div class="text-xs text-gray-600">Dinilai</div>
    </div>

    <div class="card text-center text-red-500">
        <div class="text-xl">⏳</div>
        <div class="text-2xl font-bold">{{ $belumDinilai }}</div>
        <div class="text-xs text-gray-600">Pending</div>
    </div>

</div>

<!-- LOMBA -->
<div>
    <h2 class="text-lg font-semibold mb-4">Semua Lomba</h2>

    <div class="flex gap-6 overflow-x-auto pb-4">

        @foreach($lomba as $item)

        <a href="/juri/karya/{{ $item->id }}" class="group">

            <div class="lomba-card relative">

                <!-- TOP BAR -->
                <div class="h-2 bg-gradient-to-r from-purple-500 to-blue-500"></div>

                <!-- CONTENT -->
                <div class="p-5 space-y-3">

                    <h3 class="font-semibold text-lg">
                        {{ $item->name }}
                    </h3>

                    <p class="text-sm text-gray-600 line-clamp-2">
                        {{ $item->description ?? 'Lomba menarik menanti kamu!' }}
                    </p>

                    <div class="flex justify-between text-xs text-gray-500 pt-2">
                        <span>👥 {{ $item->participants_count }}</span>
                        <span>📁 {{ $item->submissions_count }}</span>
                    </div>

                </div>

                <!-- GLOW -->
                <div class="lomba-glow"></div>

            </div>

        </a>

        @endforeach

    </div>
</div>

</div>
</div>

</body>
</html>