<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Lomba</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 font-sans">

<div x-data="{ open: false, showForm: false }" class="flex h-screen overflow-hidden">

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
<a href="/admin/lomba" class="flex items-center gap-3 p-3 rounded-xl bg-white/50">🪁 <span x-show="open">Lomba</span></a>
<a href="/admin/karya" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">🎨 <span x-show="open">Karya</span></a>
<a href="/admin/juri" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">⚖️ <span x-show="open">Juri</span></a>
<a href="/admin/ranking" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">
                     🏆 <span x-show="open">Ranking</span>
                </a>
</div>
</div>

<form action="/logout" method="POST" x-show="open">
@csrf
<button class="w-full bg-black text-white py-2 rounded-xl">🚪 Logout</button>
</form>

</div>

<!-- ================= MAIN ================= -->
<div class="flex-1 overflow-y-auto">

<!-- HEADER -->
<div class="px-10 py-6 flex justify-between items-center">

<h1 class="text-2xl font-bold">
Kelola Lomba 🪁
</h1>

<button @click="showForm = !showForm"
class="px-6 py-3 rounded-full bg-black text-white shadow-lg hover:scale-110 hover:shadow-2xl transition flex items-center gap-2">
➕ <span>Tambah Lomba</span>
</button>

</div>

<div class="px-10 pb-10 space-y-8">

<!-- ================= FORM ================= -->
<div x-show="showForm" x-transition
class="bg-white/60 backdrop-blur-xl p-6 rounded-3xl shadow-xl">

<h2 class="font-semibold mb-4">Tambah Lomba</h2>

<form action="/admin/lomba" method="POST" enctype="multipart/form-data"
class="grid md:grid-cols-2 gap-4">
@csrf

<input name="name" placeholder="Nama Lomba" class="p-3 rounded-xl border">

<input name="max_participants" placeholder="Max Peserta" class="p-3 rounded-xl border">

<input type="date" name="start_date" class="p-3 rounded-xl border">
<input type="date" name="end_date" class="p-3 rounded-xl border">

<select name="status" class="p-3 rounded-xl border">
<option value="open">Open</option>
<option value="closed">Closed</option>
<option value="finished">Finished</option>
</select>

<input type="file" name="image" class="p-2 rounded-xl border col-span-2">

<textarea name="description" placeholder="Deskripsi"
class="p-3 rounded-xl border col-span-2"></textarea>

<button class="col-span-2 bg-black text-white py-3 rounded-xl hover:scale-105 transition">
Simpan Lomba
</button>

</form>
</div>

<!-- ================= GRID ================= -->
<div class="grid md:grid-cols-3 gap-6">

@foreach($lomba as $item)

@php
    $isFull = ($item->participants_count ?? 0) >= $item->max_participants;
@endphp

<div x-data="{ edit:false }"
class="bg-white/50 backdrop-blur-xl rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden">

<!-- IMAGE -->
<div class="relative">
<img src="{{ asset('storage/'.$item->image) }}"
class="w-full h-48 object-cover">

<div class="absolute top-3 left-3 bg-black/80 text-white text-xs px-3 py-1 rounded-full">
{{ $item->status }}
</div>
</div>

<!-- CONTENT -->
<div class="p-4">

<!-- VIEW -->
<div x-show="!edit">

<h3 class="font-bold text-lg">
{{ $item->name }}
</h3>

<p class="text-sm text-gray-600 line-clamp-2">
{{ $item->description }}
</p>

<!-- PARTICIPANT INFO -->
<div class="mt-3 text-xs text-gray-600">
    👥 {{ $item->participants_count ?? 0 }} / {{ $item->max_participants }} peserta
</div>

<!-- PROGRESS BAR -->
<div class="w-full bg-gray-200 rounded-full h-2 mt-2">
    <div class="bg-black h-2 rounded-full"
         style="width: {{ ($item->participants_count ?? 0) / max(1,$item->max_participants) * 100 }}%">
    </div>
</div>

<p class="text-xs text-gray-500 mt-1">
{{ $item->start_date }} - {{ $item->end_date }}
</p>

<div class="flex gap-2 mt-4">

<!-- EDIT BUTTON -->
<form action="/admin/lomba/{{ $item->id }}/finish" method="POST" class="w-full">
@csrf
<button class="w-full bg-purple-500 text-white py-2 rounded-xl text-sm hover:scale-105 transition">
🏁 Finish
</button>
</form>

<button @click="edit = true"
class="w-full bg-blue-500 text-white py-2 rounded-xl text-sm hover:scale-105 transition">
Edit
</button>

<!-- DELETE -->
<form action="/admin/lomba/{{ $item->id }}/delete" method="POST" class="w-full">
@csrf
<button class="w-full bg-red-500 text-white py-2 rounded-xl text-sm hover:scale-105 transition">
Hapus
</button>
</form>

</div>
</div>

<!-- EDIT MODE -->
<div x-show="edit">

<form action="/admin/lomba/{{ $item->id }}/update"
method="POST" enctype="multipart/form-data" class="space-y-2">
@csrf

<input name="name" value="{{ $item->name }}"
class="w-full p-2 rounded-xl border text-sm">

<input name="max_participants" value="{{ $item->max_participants }}"
class="w-full p-2 rounded-xl border text-sm">

<select name="status" class="w-full p-2 rounded-xl border text-sm">
<option value="open" {{ $item->status=='open'?'selected':'' }}>Open</option>
<option value="closed" {{ $item->status=='closed'?'selected':'' }}>Closed</option>
<option value="finished" {{ $item->status=='finished'?'selected':'' }}>Finished</option>
</select>

<input type="date" name="start_date" value="{{ $item->start_date }}"
class="w-full p-2 rounded-xl border text-sm">

<input type="date" name="end_date" value="{{ $item->end_date }}"
class="w-full p-2 rounded-xl border text-sm">

<textarea name="description"
class="w-full p-2 rounded-xl border text-sm">{{ $item->description }}</textarea>

<input type="file" name="image" class="w-full text-sm">

<div class="flex gap-2">

<button class="w-full bg-black text-white py-2 rounded-xl text-sm hover:scale-105 transition">
Simpan
</button>

<button type="button" @click="edit = false"
class="w-full bg-gray-300 py-2 rounded-xl text-sm">
Batal
</button>

</div>

</form>
</div>

</div>
</div>

@endforeach

</div>

</div>
</div>
</div>

</body>
</html>