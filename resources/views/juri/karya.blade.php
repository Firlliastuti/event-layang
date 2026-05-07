<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Karya Peserta</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 overflow-x-hidden font-sans">

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute w-[500px] h-[500px] bg-purple-300 blur-3xl opacity-30 top-[-100px] left-[-100px]"></div>
    <div class="absolute w-[400px] h-[400px] bg-blue-300 blur-3xl opacity-30 bottom-[-100px] right-[-100px]"></div>
</div>

<!-- NAVBAR -->
<div class="navbar mx-4 my-4 flex flex-col gap-3 rounded-3xl px-4 py-4 text-center md:mx-8 md:flex-row md:items-center md:justify-between md:text-left lg:mx-10 lg:my-5 lg:rounded-full lg:px-7">
    <h1 class="text-base font-semibold leading-snug text-gray-800 sm:text-lg">
        {{ $competition->name }}
    </h1>

    <a href="/juri" class="inline-flex items-center justify-center rounded-full px-3 py-2 text-sm text-gray-600 transition hover:text-black sm:justify-start sm:px-0 sm:py-0">
        ← Kembali
    </a>
</div>

<!-- CONTENT -->
<div class="karya-wrapper mx-auto mt-6 max-w-6xl px-4 pb-10 sm:px-6 md:mt-8 lg:mt-10">

<!-- TITLE -->
<div class="karya-heading mb-5 sm:mb-6">
    <h2 class="text-xl font-bold text-gray-800 sm:text-2xl">
        🎨 Karya Peserta
    </h2>
    <p class="mt-1 text-sm leading-relaxed text-gray-600">
        Daftar karya yang dikumpulkan oleh peserta lomba ini
    </p>
</div>

<!-- GRID -->
<div class="karya-grid grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-5 lg:grid-cols-3 lg:gap-6">

@foreach($submissions as $item)

@php
    // ✅ cek apakah juri ini sudah menilai
    $isScored = $item->scores->where('juri_id', auth()->id())->first();

    // ✅ hitung rata-rata nilai
    $avgScore = $item->scores->avg('score');

    // ✅ jumlah juri yang sudah nilai
    $totalJuri = $item->scores->count();
@endphp

<div class="group w-full rounded-2xl bg-white/35 p-3 shadow-[0_10px_30px_rgba(0,0,0,0.08)] backdrop-blur-[22px] transition duration-300 sm:p-3.5 md:hover:-translate-y-2 md:hover:scale-[1.02] md:hover:shadow-[0_20px_60px_rgba(0,0,0,0.15)] lg:rounded-[24px]">

    <!-- IMAGE -->
    <div class="relative overflow-hidden rounded-xl">
        <img src="{{ asset('storage/'.$item->photo) }}"
             class="karya-photo h-52 w-full object-cover transition duration-500 group-hover:scale-105 md:h-48 lg:h-44">
    </div>

    <!-- CONTENT -->
    <div class="mt-3 space-y-1.5">

        <p class="karya-title text-base font-semibold leading-snug text-gray-800 sm:text-lg">
            {{ $item->title }}
        </p>

        <p class="text-sm text-gray-600">
            👤 {{ $item->user->name }}
        </p>

        <!-- STATUS -->
        <p class="text-sm mt-2 font-medium
        {{ $isScored ? 'text-green-600' : 'text-red-500' }}">

            {{ $isScored ? '✔ Sudah dinilai' : '⏳ Belum dinilai' }}

        </p>

        <!-- NILAI INFO -->
        <div class="mt-1 flex flex-wrap gap-x-2 gap-y-1 text-xs text-gray-500">
            ⭐ Avg: {{ $avgScore ? number_format($avgScore,1) : '-' }}
            • Juri: {{ $totalJuri }}
        </div>

    </div>

    <!-- BUTTON -->
    <a href="/juri/nilai/{{ $item->id }}"
       class="karya-button mt-4 block rounded-xl bg-black px-4 py-2.5 text-center text-sm font-medium text-white transition hover:scale-105 sm:py-2">

        {{ $isScored ? 'Edit Nilai' : 'Beri Nilai' }}

    </a>

</div>

@endforeach

</div>

</div>

</body>
</html>
