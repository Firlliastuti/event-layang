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

<!-- SIDEBAR -->
<div :class="open ? 'w-64' : 'w-16'"
class="h-full bg-white/40 backdrop-blur-2xl shadow-2xl transition-all duration-300 p-4 flex flex-col justify-between">

<div>
<button @click="open = !open"
class="mb-6 bg-black text-white px-3 py-1 rounded-full">
☰
</button>

<div class="space-y-4 text-sm">
<a href="/admin" class="flex items-center gap-3 p-3 rounded-xl">🏠 <span x-show="open">Dashboard</span></a>
<a href="/admin/peserta" class="flex items-center gap-3 p-3 rounded-xl">👥 <span x-show="open">Peserta</span></a>
<a href="/admin/lomba" class="flex items-center gap-3 p-3 rounded-xl">🪁 <span x-show="open">Lomba</span></a>
<a href="/admin/karya" class="flex items-center gap-3 p-3 rounded-xl">🎨 <span x-show="open">Karya</span></a>
<a href="/admin/juri" class="flex items-center gap-3 p-3 rounded-xl">⚖️ <span x-show="open">Juri</span></a>
<a href="/admin/ranking" class="flex items-center gap-3 p-3 rounded-xl bg-white/50">🏆 <span x-show="open">Ranking</span></a>
</div>
</div>

<form action="/logout" method="POST" x-show="open">
@csrf
<button class="w-full bg-black text-white py-2 rounded-xl">
🚪 Logout
</button>
</form>

</div>

<!-- MAIN -->
<div class="flex-1 overflow-y-auto">

<!-- HEADER -->
<div class="px-10 py-6 flex justify-between items-center">

<h1 class="text-2xl font-bold">
Leaderboard - {{ $competition->name }} 🏆
</h1>

</div>

<div class="px-10 pb-10 space-y-10">

<!-- TOP 3 -->
<div class="grid md:grid-cols-3 gap-6">

@foreach($ranking->take(3) as $index => $item)

<div class="top-card p-6 text-center shadow-lg">

<div class="text-4xl mb-3">
@if($index == 0) 🥇
@elseif($index == 1) 🥈
@else 🥉
@endif
</div>

<img src="{{ asset('storage/'.$item['photo']) }}"
class="w-24 h-24 object-cover rounded-2xl mx-auto mb-4 shadow">

<h3 class="font-bold text-lg">
{{ $item['title'] }}
</h3>

<p class="text-sm text-gray-600">
{{ $item['user'] }}
</p>

<p class="text-blue-600 font-bold mt-3 text-xl">
{{ number_format($item['nilai'],1) }}
</p>

</div>

@endforeach

</div>

<!-- LIST -->
<div class="space-y-4">

@foreach($ranking as $index => $item)

<div class="card flex items-center justify-between p-4">

<div class="flex items-center gap-4">

<div class="text-xl font-bold w-10 text-center">
@if($index == 0) 🥇
@elseif($index == 1) 🥈
@elseif($index == 2) 🥉
@else #{{ $index+1 }}
@endif
</div>

<img src="{{ asset('storage/'.$item['photo']) }}"
class="w-14 h-14 object-cover rounded-xl shadow">

<div>
<p class="font-semibold">
{{ $item['title'] }}
</p>
<p class="text-sm text-gray-600">
{{ $item['user'] }}
</p>
</div>

</div>

<div class="text-lg font-bold text-blue-600">
{{ number_format($item['nilai'],1) }}
</div>

</div>

@endforeach

</div>

</div>

</div>

</div>

</body>
</html>