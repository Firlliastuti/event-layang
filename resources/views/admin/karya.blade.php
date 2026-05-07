<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Karya</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 font-[Outfit]">

<div x-data="{ open: false }" class="flex h-screen overflow-hidden">

    <!-- ================= SIDEBAR ================= -->
    <div :class="open ? 'w-64' : 'w-16'"
    class="h-full bg-white/40 backdrop-blur-2xl shadow-2xl 
    transition-all duration-300 p-4 flex flex-col justify-between">

        <!-- MENU -->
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

                <a href="/admin/karya" class="flex items-center gap-3 p-3 rounded-xl bg-white/50">
                    🎨 <span x-show="open">Karya</span>
                </a>

                <a href="/admin/juri" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">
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

        <!-- TOP -->
        <div class="flex justify-between items-center px-10 py-6">
            <h1 class="text-2xl font-bold">
                Kelola Karya 🎨
            </h1>
        </div>

        <!-- CONTENT -->
        <div class="px-10 pb-10">

            <!-- FILTER LOMBA -->
            <div class="flex gap-3 mb-8 overflow-x-auto">

                <!-- SEMUA -->
<a href="/admin/karya"
class="px-4 py-2 rounded-full text-sm whitespace-nowrap transition
{{ request()->is('admin/karya') ? 'bg-black text-white' : 'bg-white/40 hover:bg-black hover:text-white' }}">
    Semua
</a>

<!-- PER LOMBA -->
@foreach($lomba as $item)
<a href="/admin/karya/{{ $item->id }}"
class="px-4 py-2 rounded-full text-sm whitespace-nowrap transition
{{ request()->is('admin/karya/'.$item->id) ? 'bg-black text-white' : 'bg-white/40 hover:bg-black hover:text-white' }}">
    {{ $item->name }}
</a>
@endforeach

            </div>

            <!-- GRID -->
            <div class="grid md:grid-cols-3 gap-6">

                @forelse($submissions as $item)
                <div class="bg-white/40 backdrop-blur-xl rounded-3xl shadow hover:scale-105 transition overflow-hidden">

                    <!-- IMAGE -->
                    <div class="relative">
                        <img src="{{ asset('storage/' . $item->photo) }}"
                        class="w-full h-48 object-cover cursor-pointer hover:scale-105 transition"
                        onclick="openModal('{{ asset('storage/' . $item->photo) }}')">

                        <div class="absolute top-3 left-3 bg-black/70 text-white text-xs px-3 py-1 rounded-full">
                            {{ $item->competition->name ?? '-' }}
                        </div>
                    </div>

                    <!-- CONTENT -->
                    <div class="p-4">
                        <h3 class="font-bold text-lg">
                            {{ $item->title }}
                        </h3>

                        <p class="text-sm text-gray-600">
                            {{ $item->user->name }}
                        </p>

                        <form action="/admin/karya/{{ $item->id }}/delete" method="POST" class="mt-4">
                            @csrf
                            <button class="w-full bg-red-500 text-white py-2 rounded-xl text-sm hover:scale-105 transition">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
                @empty
                <p class="text-gray-500">Belum ada karya</p>
                @endforelse

            </div>

        </div>

    </div>

</div>


<!-- ================= MODAL ================= -->
<div id="imageModal"
class="fixed inset-0 bg-black/70 backdrop-blur-lg flex items-center justify-center
opacity-0 pointer-events-none transition duration-300 z-[999]">

    <div class="relative max-w-4xl w-full px-6">

        <button onclick="closeModal()"
        class="absolute -top-10 right-0 text-white text-3xl">
            ✕
        </button>

        <img id="modalImage"
        class="w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl scale-95 transition">
    </div>

</div>


<script>
function openModal(src) {
    const modal = document.getElementById('imageModal');
    const img = document.getElementById('modalImage');

    img.src = src;

    modal.classList.remove('opacity-0', 'pointer-events-none');
    img.classList.add('scale-100');
}

function closeModal() {
    const modal = document.getElementById('imageModal');
    const img = document.getElementById('modalImage');

    modal.classList.add('opacity-0', 'pointer-events-none');
    img.classList.remove('scale-100');
}

// klik luar close
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target.id === 'imageModal') {
        closeModal();
    }
});
</script>

</body>
</html>