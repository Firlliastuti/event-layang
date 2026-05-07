<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ranking Juri</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 font-sans">

<!-- NAVBAR -->
<div class="flex justify-between items-center px-10 py-6">

    <h1 class="text-xl font-semibold">
        🎯 Ranking Juri
    </h1>

    <a href="/juri"
       class="text-sm text-gray-600 hover:text-black transition">
        ← Dashboard
    </a>

</div>

<div class="px-10 pb-10 space-y-10">

<!-- TITLE -->
<h1 class="text-2xl font-bold">
    Leaderboard - {{ $competition->name }} 🏆
</h1>

<!-- TOP 3 -->
<div class="grid md:grid-cols-3 gap-6">

@foreach($submissions->take(3) as $index => $item)

<div class="top-card p-6 text-center shadow-lg">

<div class="text-4xl mb-3">
@if($index == 0) 🥇
@elseif($index == 1) 🥈
@else 🥉
@endif
</div>

<img src="{{ asset('storage/'.$item->photo) }}"
class="w-24 h-24 object-cover rounded-2xl mx-auto mb-4 shadow">

<h3 class="font-bold text-lg">
{{ $item->title }}
</h3>

<p class="text-sm text-gray-600">
{{ $item->user->name }}
</p>

<p class="text-blue-600 font-bold mt-3 text-xl">
{{ number_format($item->avg_score ?? 0,1) }}
</p>

</div>

@endforeach

</div>

<!-- LIST -->
<div class="space-y-4">

@foreach($submissions as $index => $item)

<div class="card flex items-center justify-between p-4">

<div class="flex items-center gap-4">

<div class="text-xl font-bold w-10 text-center">
@if($index == 0) 🥇
@elseif($index == 1) 🥈
@elseif($index == 2) 🥉
@else #{{ $index+1 }}
@endif
</div>

<img src="{{ asset('storage/'.$item->photo) }}"
class="w-14 h-14 object-cover rounded-xl shadow">

<div>
<p class="font-semibold">
{{ $item->title }}
</p>
<p class="text-sm text-gray-600">
{{ $item->user->name }}
</p>
</div>

</div>

<div class="text-lg font-bold text-blue-600">
{{ number_format($item->avg_score ?? 0,1) }}
</div>

</div>

@endforeach

</div>

</div>

</body>
</html>