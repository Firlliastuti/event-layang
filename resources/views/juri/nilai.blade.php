<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nilai Karya</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root{
        --dark:#1a1a2e;
        --glass:rgba(255,255,255,0.58);
    }

    body{
        font-family:'Fredoka',sans-serif;
        background: linear-gradient(180deg, #bfe9ff 0%, #e8f8ff 40%, #d4f5c4 80%, #f0fae8 100%);
        overflow-x:hidden;
        color:var(--dark);
    }

    .glass{
        background:var(--glass);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        border:1px solid rgba(255,255,255,0.55);
        box-shadow:0 8px 32px rgba(0,0,0,0.08);
    }

    .cloud{
        position:absolute;
        animation:float 16s ease-in-out infinite;
    }

    @keyframes float{
        0%,100%{transform:translateX(0)}
        50%{transform:translateX(24px)}
    }

    .slider::-webkit-slider-thumb{
        appearance:none;
        width:28px;
        height:28px;
        border-radius:999px;
        background:#1a1a2e;
        border:4px solid white;
        cursor:pointer;
        box-shadow:0 4px 12px rgba(0,0,0,0.2);
    }

    .slider::-moz-range-thumb{
        width:28px;
        height:28px;
        border:none;
        border-radius:999px;
        background:#1a1a2e;
        cursor:pointer;
    }
</style>

</head>

<body>

<!-- BACKGROUND -->
<div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">

    <div class="absolute top-10 right-10 w-28 h-28 bg-yellow-300 rounded-full blur-3xl opacity-60"></div>

    <div class="absolute -top-20 -left-20 w-[400px] h-[400px] bg-sky-300 opacity-30 blur-3xl rounded-full"></div>

    <div class="absolute bottom-[-100px] right-[-100px] w-[420px] h-[420px] bg-green-200 opacity-30 blur-3xl rounded-full"></div>

    <div class="absolute top-20 left-10 text-4xl opacity-60 cloud">☁️</div>
    <div class="absolute top-56 right-16 text-3xl opacity-50 cloud" style="animation-delay:2s">☁️</div>
    <div class="absolute bottom-24 left-1/3 text-2xl opacity-40 cloud" style="animation-delay:4s">☁️</div>

    <div class="absolute top-24 right-1/4 text-2xl animate-bounce">🪁</div>
    <div class="absolute bottom-24 right-20 text-xl animate-bounce delay-300">🪁</div>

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
                🎯 Nilai Karya
            </h1>

            <p class="text-sm text-gray-500">
                Berikan penilaian terbaik untuk peserta
            </p>
        </div>

        <a href="/juri/karya/{{ $submission->competition_id }}"
           class="px-5 py-2 rounded-full glass text-sm font-semibold text-gray-700 hover:bg-white/80 transition">
            ← Kembali
        </a>

    </div>

</nav>

<!-- CONTENT -->
<div class="max-w-7xl mx-auto px-4 md:px-8 py-8">

<div class="grid lg:grid-cols-2 gap-6 lg:gap-8">

<!-- LEFT -->
<div class="glass rounded-[32px] overflow-hidden">

    <div class="relative">

        <img src="{{ asset('storage/'.$submission->photo) }}"
             class="w-full h-[320px] md:h-[500px] object-cover">

        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

        <div class="absolute bottom-5 left-5 text-white">

            <p class="text-sm opacity-90">
                👤 {{ $submission->user->name }}
            </p>

            <h2 class="text-2xl md:text-3xl font-bold mt-1">
                {{ $submission->title }}
            </h2>

        </div>

    </div>

</div>

<!-- RIGHT -->
<div class="glass rounded-[32px] p-6 md:p-10 flex flex-col justify-center">

<form action="/juri/nilai/{{ $submission->id }}" method="POST">

@csrf

<h2 class="text-3xl md:text-4xl font-bold text-[#1a1a2e]">
    Beri Nilai 🏆
</h2>

<p class="text-gray-500 mt-2">
    Geser slider untuk menentukan skor karya peserta
</p>

@php
$myScore = optional(
    $submission->scores->where('juri_id', auth()->id())->first()
)->score ?? 50;
@endphp

<!-- SCORE -->
<div class="mt-10 text-center">

    <div id="scoreValue"
         class="text-7xl md:text-8xl font-bold text-[#1a1a2e] transition-all duration-300">
        {{ $myScore }}
    </div>

    <p class="text-gray-500 mt-2">
        Score / 100
    </p>

</div>

<!-- SLIDER -->
<div class="mt-10">

    <input type="range"
           name="score"
           min="0"
           max="100"
           value="{{ $myScore }}"
           oninput="updateScore(this.value)"
           class="slider w-full h-3 rounded-full appearance-none bg-white/80 cursor-pointer">

    <div class="flex justify-between text-sm text-gray-400 mt-3">
        <span>0</span>
        <span>100</span>
    </div>

</div>

<!-- BUTTON -->
<button
class="w-full mt-10 py-4 rounded-[22px]
bg-[#1a1a2e] text-white text-sm md:text-base font-semibold
hover:opacity-90 transition">

    Simpan Nilai

</button>

</form>

<!-- NEXT -->
@if($next)

<a href="/juri/nilai/{{ $next->id }}"
   class="mt-5 text-center text-sm font-semibold text-[#1a1a2e] hover:underline">

    Next Karya →

</a>

@endif

</div>

</div>

</div>

</div>

<script>
function updateScore(val) {
    document.getElementById('scoreValue').innerText = val;
}
</script>

</body>
</html>