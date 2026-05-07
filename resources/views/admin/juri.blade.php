<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Juri</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 font-sans">

<div x-data="{ open: false }" class="flex h-screen overflow-hidden">

<!-- ================= SIDEBAR ================= -->
<div :class="open ? 'w-64' : 'w-16'"
class="h-full bg-white/40 backdrop-blur-2xl shadow-2xl transition-all duration-300 p-4 flex flex-col justify-between">

<div>
<button @click="open = !open"
class="mb-6 bg-black text-white px-3 py-1 rounded-full hover:scale-105 transition">
☰
</button>

<div class="space-y-4 text-sm">

<a href="/admin" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">
🏠 <span x-show="open">Dashboard</span>
</a>

<a href="/admin/peserta" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">
👥 <span x-show="open">Peserta</span>
</a>

<a href="/admin/lomba" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">
🪁 <span x-show="open">Lomba</span>
</a>

<a href="/admin/karya" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">
🎨 <span x-show="open">Karya</span>
</a>

<a href="/admin/juri" class="flex items-center gap-3 p-3 rounded-xl bg-white/50">
⚖️ <span x-show="open">Juri</span>
</a>

<a href="/admin/ranking" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">
🏆 <span x-show="open">Ranking</span>
</a>

</div>
</div>

<!-- LOGOUT -->
<form action="/logout" method="POST" x-show="open">
@csrf
<button class="w-full bg-black text-white py-2 rounded-xl">
🚪 Logout
</button>
</form>

</div>

<!-- ================= MAIN ================= -->
<div class="flex-1 overflow-y-auto">

<!-- HEADER -->
<div class="px-10 py-6 flex justify-between items-center">
<h1 class="text-2xl font-bold">
Kelola Juri ⚖️
</h1>
</div>

<div class="px-10 pb-10 space-y-8">

<!-- ================= LIST ================= -->
<div class="grid md:grid-cols-3 gap-6">

@forelse($juri as $item)

@php
    $done = $item->scores_count ?? 0;
    $total = $totalKarya ?? 0;
    $percent = $total > 0 ? round(($done / $total) * 100) : 0;
@endphp

<div class="bg-white/50 backdrop-blur-xl rounded-3xl p-6 shadow hover:scale-105 transition">

<!-- HEADER -->
<div class="flex items-center gap-4 mb-4">

<div class="w-12 h-12 rounded-full bg-black text-white flex items-center justify-center font-bold">
{{ strtoupper(substr($item->name, 0, 1)) }}
</div>

<div>
<p class="font-semibold">{{ $item->name }}</p>
<p class="text-xs text-gray-500">{{ $item->email }}</p>
</div>

</div>

<!-- STAT -->
<div class="mb-3">
<p class="text-sm">
Dinilai: <span class="font-bold">{{ $done }}</span> / {{ $total }}
</p>
</div>

<!-- PROGRESS -->
<div class="w-full bg-gray-200 rounded-full h-2 mb-3">
    <div class="bg-blue-500 h-2 rounded-full transition-all duration-500"
         style="width: {{ $percent }}%">
    </div>
</div>

<!-- STATUS -->
<div class="mb-4">
    @if($percent == 0)
        <span class="text-xs px-3 py-1 bg-gray-300 rounded-full">
            Belum Mulai
        </span>
    @elseif($percent < 100)
        <span class="text-xs px-3 py-1 bg-yellow-400 text-white rounded-full">
            Proses
        </span>
    @else
        <span class="text-xs px-3 py-1 bg-green-500 text-white rounded-full">
            Selesai
        </span>
    @endif
</div>

<!-- DELETE -->
<form action="/admin/juri/{{ $item->id }}/delete" method="POST">
@csrf
<button class="w-full bg-red-500 text-white py-2 rounded-xl text-sm hover:scale-105 transition">
Hapus
</button>
</form>

</div>

@empty
<p class="text-gray-500">Belum ada juri</p>
@endforelse

</div>

</div>
</div>

</div>

</body>
</html>