<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ranking Juri</title>

@vite(['resources/css/app.css'])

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
<div class="max-w-6xl mx-auto px-6 mt-10 space-y-6">

<!-- TITLE -->
<h2 class="text-3xl font-bold text-gray-800">
    🏆 Ranking Lomba
</h2>

<p class="text-gray-600">
    Pilih lomba untuk melihat ranking peserta berdasarkan hasil penilaian juri.
</p>

<!-- GRID -->
<div class="grid md:grid-cols-3 gap-6 mt-6">

@foreach($competitions as $item)

<a href="/juri/ranking/{{ $item->id }}" class="group">

    <div class="ranking-card relative overflow-hidden">

        <!-- TOP GRADIENT -->
        <div class="h-2 bg-gradient-to-r from-purple-500 to-blue-500 rounded-t-2xl"></div>

        <!-- CONTENT -->
        <div class="p-4 space-y-2">

            <h3 class="font-semibold text-lg">
                {{ $item->name }}
            </h3>

            <p class="text-sm text-gray-600">
                📅 {{ $item->start_date }}
            </p>

            <!-- STATUS -->
            <div class="mt-3">
                @if($item->is_published)
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Published
                    </span>
                @else
                    <span class="text-xs bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                        Draft
                    </span>
                @endif
            </div>

        </div>

        <!-- HOVER GLOW -->
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition
        bg-gradient-to-r from-purple-400/20 to-blue-400/20"></div>

    </div>

</a>

@endforeach

</div>

</div>

</body>
</html>