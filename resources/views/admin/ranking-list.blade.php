<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Ranking</title>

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

<a href="/admin" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">🏠 <span x-show="open">Dashboard</span></a>
<a href="/admin/peserta" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">👥 <span x-show="open">Peserta</span></a>
<a href="/admin/lomba" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">🪁 <span x-show="open">Lomba</span></a>
<a href="/admin/karya" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">🎨 <span x-show="open">Karya</span></a>
<a href="/admin/juri" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">⚖️ <span x-show="open">Juri</span></a>
<a href="/admin/ranking" class="flex items-center gap-3 p-3 rounded-xl bg-white/50">🏆 <span x-show="open">Ranking</span></a>

</div>
</div>

<form action="/logout" method="POST" x-show="open">
@csrf
<button class="w-full bg-black text-white py-2 rounded-xl hover:scale-105 transition">
🚪 Logout
</button>
</form>

</div>

<!-- ================= MAIN ================= -->
<div class="flex-1 overflow-y-auto">

<!-- HEADER -->
<div class="px-10 py-8">

<h1 class="text-2xl font-bold mb-2">
Pilih Lomba untuk melihat Ranking 🏆
</h1>

<p class="text-sm text-gray-600">
Pilih salah satu lomba untuk melihat leaderboard peserta
</p>

</div>

<!-- GRID -->
<div class="px-10 pb-10 grid md:grid-cols-3 gap-6">

@forelse($lomba as $item)

<a href="/admin/ranking/{{ $item->id }}"
class="card block p-5">

<!-- IMAGE -->
<div class="relative">

<img src="{{ asset('storage/'.$item->image) }}"
class="w-full h-40 object-cover rounded-xl mb-4">

<!-- STATUS BADGE -->
<div class="absolute top-3 left-3 text-xs px-3 py-1 rounded-full text-white
@if($item->status=='open') bg-green-500
@elseif($item->status=='closed') bg-yellow-500
@else bg-gray-700
@endif">
    {{ strtoupper($item->status) }}
</div>

</div>

<h3 class="font-bold text-lg">
{{ $item->name }}
</h3>

<p class="text-sm text-gray-600 mt-1">
{{ $item->start_date }} - {{ $item->end_date }}
</p>

</a>

@empty

<div class="col-span-3 text-center py-20">
    <div class="text-5xl mb-3">🏆</div>
    <p class="text-gray-600">Belum ada lomba tersedia</p>
</div>

@endforelse

</div>

</div>

</div>

</body>
</html>