<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 font-[Outfit]">

<div x-data="{ open: false }" class="flex h-screen overflow-hidden">

    <!-- ================= SIDEBAR ================= -->
    <div :class="open ? 'w-64' : 'w-16'"
class="h-full bg-white/40 backdrop-blur-2xl shadow-2xl 
transition-all duration-300 p-4 flex flex-col justify-between">
        <div>

            <!-- TOGGLE -->
            <button @click="open = !open"
            class="mb-6 bg-black text-white px-3 py-1 rounded-full hover:scale-105 transition">
                ☰
            </button>

            <!-- MENU -->
            <div class="space-y-4 text-sm">

                <a href="/admin" class="flex items-center gap-3 p-3 rounded-xl bg-white/50">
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

        <!-- TOP BAR -->
        <div class="flex justify-between items-center px-10 py-6">
            <h1 class="text-2xl font-bold">
                Hello Admin 👋
            </h1>
        </div>

        <!-- CONTENT -->
        <div class="px-10 pb-10">

            <!-- STATS -->
            <div class="grid md:grid-cols-5 gap-6 mb-10">

                <div class="bg-white/40 backdrop-blur-xl p-6 rounded-2xl shadow hover:scale-105 transition">
                    <p class="text-sm text-gray-600">Total Peserta</p>
                    <h2 class="text-2xl font-bold">{{ $totalPeserta }}</h2>
                </div>

                <div class="bg-white/40 backdrop-blur-xl p-6 rounded-2xl shadow hover:scale-105 transition">
                    <p class="text-sm text-gray-600">Accepted</p>
                    <h2 class="text-2xl font-bold text-green-600">{{ $accepted }}</h2>
                </div>

                <div class="bg-white/40 backdrop-blur-xl p-6 rounded-2xl shadow hover:scale-105 transition">
                    <p class="text-sm text-gray-600">Pending</p>
                    <h2 class="text-2xl font-bold text-yellow-500">{{ $pending }}</h2>
                </div>

                <div class="bg-white/40 backdrop-blur-xl p-6 rounded-2xl shadow hover:scale-105 transition">
    <p class="text-sm text-gray-600">Rejected</p>
    <h2 class="text-2xl font-bold text-red-500">{{ $rejected }}</h2>
</div>

                <div class="bg-white/40 backdrop-blur-xl p-6 rounded-2xl shadow hover:scale-105 transition">
                    <p class="text-sm text-gray-600">Total Karya</p>
                    <h2 class="text-2xl font-bold">{{ $totalKarya }}</h2>
                </div>

            </div>

            <!-- MAIN GRID -->
            <div class="grid md:grid-cols-3 gap-6">

                <!-- LEFT -->
                <div class="md:col-span-2 space-y-6">

                    <!-- Pending Users -->
                    <div class="bg-white/40 backdrop-blur-xl p-6 rounded-3xl shadow">

                        <div class="flex justify-between mb-4">
                            <h2 class="font-semibold text-lg">Menunggu ACC</h2>
                            <a href="/admin/peserta" class="text-sm text-blue-600">Lihat Semua</a>
                        </div>

                        <div class="space-y-3">

                            @forelse($pendingUsers as $user)
                            <div class="flex justify-between items-center bg-white/60 p-3 rounded-xl">

                                <div>
                                    <p class="font-semibold">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>

                                <div class="flex gap-2">

                                    <form action="/admin/users/{{ $user->id }}/accept" method="POST">
                                        @csrf
                                        <button class="px-3 py-1 bg-green-500 text-white rounded-lg text-xs">
                                            ACC
                                        </button>
                                    </form>

                                    <form action="/admin/users/{{ $user->id }}/reject" method="POST">
                                        @csrf
                                        <button class="px-3 py-1 bg-red-500 text-white rounded-lg text-xs">
                                            Reject
                                        </button>
                                    </form>

                                </div>

                            </div>
                            @empty
                            <p class="text-sm text-gray-500">Tidak ada data</p>
                            @endforelse

                        </div>

                    </div>

                    <!-- Latest Karya -->
                    <div class="bg-white/40 backdrop-blur-xl p-6 rounded-3xl shadow">

                        <h2 class="font-semibold text-lg mb-4">Karya Terbaru</h2>

                        <div class="grid grid-cols-2 gap-4">

                            @foreach($latestSubmissions as $item)
                            <div class="bg-white/60 rounded-xl p-3">

                                <img src="{{ asset('storage/' . $item->photo) }}"
                                class="w-full h-32 object-cover rounded-lg mb-2">

                                <p class="text-sm font-semibold">{{ $item->title }}</p>
                                <p class="text-xs text-gray-500">{{ $item->user->name }}</p>

                            </div>
                            @endforeach

                        </div>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="space-y-6">

                    <!-- Quick Action -->
                    <div class="bg-white/40 backdrop-blur-xl p-6 rounded-3xl shadow">

                        <h2 class="font-semibold mb-4">Quick Action</h2>

                        <div class="flex flex-col gap-3">

                            <a href="/admin/lomba"
                            class="px-4 py-2 rounded-xl bg-black text-white text-center hover:scale-105 transition">
                                + Tambah Lomba
                            </a>

                            <a href="/admin/karya"
                            class="px-4 py-2 rounded-xl bg-white/60 text-center hover:scale-105 transition">
                                Lihat Karya
                            </a>

                        </div>

                    </div>

                    <!-- INFO -->
                    <div class="bg-gradient-to-br from-blue-400 to-purple-400 text-white p-6 rounded-3xl shadow">

                        <h2 class="font-bold mb-2">Festival Layang 🪁</h2>
                        <p class="text-sm opacity-90">
                            Kelola lomba, peserta, dan penilaian dengan mudah dalam satu dashboard.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>