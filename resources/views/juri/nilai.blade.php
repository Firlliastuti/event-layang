<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Nilai Karya</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 overflow-x-hidden font-sans">

<!-- BACKGROUND GLOW -->
<div class="fixed inset-0 -z-10">
    <div class="absolute w-[500px] h-[500px] bg-purple-300 blur-3xl opacity-30 top-[-100px] left-[-100px]"></div>
    <div class="absolute w-[400px] h-[400px] bg-blue-300 blur-3xl opacity-30 bottom-[-100px] right-[-100px]"></div>
</div>

<!-- NAVBAR -->
<div class="navbar">

    <h1 class="font-semibold text-lg">
        🎯 Nilai Karya
    </h1>

    <!-- ✅ FIX: ganti lomba_id → competition_id -->
    <a href="/juri/karya/{{ $submission->competition_id }}"
       class="text-sm text-gray-600 hover:text-black transition">
        ← Kembali
    </a>

</div>

<!-- CONTENT -->
<div class="min-h-screen flex items-center justify-center px-6 pb-10">

<div class="w-full max-w-5xl grid md:grid-cols-2 gap-8">

<!-- LEFT: IMAGE -->
<div class="card overflow-hidden">

    <img src="{{ asset('storage/'.$submission->photo) }}"
         class="w-full h-[420px] object-cover rounded-t-3xl">

    <div class="p-5 space-y-1">
        <h2 class="font-semibold text-lg">
            {{ $submission->title }}
        </h2>

        <p class="text-sm text-gray-600">
            👤 {{ $submission->user->name }}
        </p>
    </div>

</div>

<!-- RIGHT: FORM -->
<div class="card p-8 flex flex-col justify-center">

<form action="/juri/nilai/{{ $submission->id }}" method="POST">
@csrf

<h2 class="text-xl font-bold mb-6">
    Beri Nilai 🎯
</h2>

<!-- ✅ FIX: ambil score dari tabel scores -->
@php
$myScore = optional(
    $submission->scores->where('juri_id', auth()->id())->first()
)->score ?? 50;
@endphp

<!-- SCORE -->
<div class="text-center mb-6">
    <div id="scoreValue" class="score">
        {{ $myScore }}
    </div>
    <p class="text-xs text-gray-500">Skor 0 - 100</p>
</div>

<!-- SLIDER -->
<input type="range"
       name="score"
       min="0"
       max="100"
       value="{{ $myScore }}"
       oninput="updateScore(this.value)">

<!-- LABEL -->
<div class="flex justify-between text-xs text-gray-500 mt-2">
    <span>0</span>
    <span>100</span>
</div>

<!-- BUTTON -->
<button class="w-full mt-8 bg-black text-white py-3 rounded-xl
hover:scale-105 hover:shadow-xl transition">
    Simpan Nilai
</button>

</form>

<!-- NEXT -->
@if($next)
<a href="/juri/nilai/{{ $next->id }}"
class="block mt-5 text-center text-sm text-blue-600 hover:underline">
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