<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nilai Karya</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    body{
        font-family: 'Outfit', sans-serif;
    }
</style>

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 min-h-screen overflow-x-hidden">

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute w-[500px] h-[500px] bg-purple-300/40 blur-3xl top-[-120px] left-[-120px]"></div>
    <div class="absolute w-[400px] h-[400px] bg-blue-300/40 blur-3xl bottom-[-100px] right-[-100px]"></div>
</div>

<!-- NAVBAR -->
<div class="w-full px-5 md:px-10 py-5 flex items-center justify-between">

    <h1 class="text-xl font-semibold text-gray-800">
        🎯 Nilai Karya
    </h1>

    <a href="/juri/karya/{{ $submission->competition_id }}"
       class="text-sm text-gray-600 hover:text-black transition">
        ← Kembali
    </a>

</div>

<!-- CONTENT -->
<div class="px-5 md:px-10 pb-10">

<div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">

<!-- LEFT CARD -->
<div class="bg-white/40 backdrop-blur-2xl rounded-[32px] overflow-hidden shadow-xl border border-white/30">

    <img src="{{ asset('storage/'.$submission->photo) }}"
         class="w-full h-[300px] md:h-[500px] object-cover">

    <div class="p-6">

        <h2 class="text-2xl font-bold text-gray-800">
            {{ $submission->title }}
        </h2>

        <p class="mt-2 text-gray-600 text-sm">
            👤 {{ $submission->user->name }}
        </p>

    </div>

</div>

<!-- RIGHT CARD -->
<div class="bg-white/40 backdrop-blur-2xl rounded-[32px] shadow-xl border border-white/30 p-6 md:p-10 flex flex-col justify-center">

<form action="/juri/nilai/{{ $submission->id }}" method="POST">
@csrf

<h2 class="text-3xl font-bold text-gray-800 mb-8">
    Beri Nilai 🎯
</h2>

@php
$myScore = optional(
    $submission->scores->where('juri_id', auth()->id())->first()
)->score ?? 50;
@endphp

<!-- SCORE DISPLAY -->
<div class="text-center mb-8">

    <div id="scoreValue"
         class="text-6xl font-bold text-black mb-2 transition-all duration-300">
        {{ $myScore }}
    </div>

    <p class="text-sm text-gray-500">
        Skor 0 - 100
    </p>

</div>

<!-- SLIDER -->
<div class="mb-2">

<input type="range"
       name="score"
       min="0"
       max="100"
       value="{{ $myScore }}"
       oninput="updateScore(this.value)"
       class="w-full h-3 rounded-full appearance-none bg-white accent-black cursor-pointer">

</div>

<!-- LABEL -->
<div class="flex justify-between text-sm text-gray-500">
    <span>0</span>
    <span>100</span>
</div>

<!-- BUTTON -->
<button
class="w-full mt-10 bg-black text-white py-4 rounded-2xl font-semibold
hover:scale-[1.02] hover:shadow-2xl transition duration-300">

    Simpan Nilai

</button>

</form>

<!-- NEXT -->
@if($next)
<a href="/juri/nilai/{{ $next->id }}"
class="mt-6 text-center text-sm font-medium text-blue-600 hover:underline">
    Next Karya →
</a>
@endif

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