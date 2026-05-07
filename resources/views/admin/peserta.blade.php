<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Peserta</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 font-sans">

<div x-data="{ open: false, tab: 'all' }" class="flex">

    <!-- ================= SIDEBAR ================= -->
    <div 
        :class="open ? 'w-64' : 'w-20'"
        class="h-screen fixed left-0 top-0 z-50
        bg-white/40 backdrop-blur-2xl shadow-2xl 
        transition-all duration-300 p-4 flex flex-col justify-between">

        <div>
            <button @click="open = !open"
            class="mb-6 bg-black text-white px-3 py-1 rounded-full">
                ☰
            </button>

            <div class="space-y-4 text-sm">

                <a href="/admin" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/40">
                    🏠 <span x-show="open">Dashboard</span>
                </a>

                <a href="/admin/peserta" class="flex items-center gap-3 p-3 rounded-xl bg-white/50">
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

        <form action="/logout" method="POST" x-show="open">
            @csrf
            <button class="w-full bg-black text-white py-2 rounded-xl">
                🚪 Logout
            </button>
        </form>

    </div>

    <!-- ================= MAIN ================= -->
    <div 
        class="flex-1 transition-all duration-300"
        :class="open ? 'ml-64' : 'ml-20'">

        <!-- HEADER -->
        <div class="px-10 py-6">
            <h1 class="text-3xl font-bold mb-2">
                Kelola Peserta 👥
            </h1>
            <p class="text-gray-600">
                Manage semua peserta lomba
            </p>
        </div>

        <div class="px-10 pb-10">

            <!-- ================= PROGRESS ================= -->
            @php
                $total = $accepted + $pending + $rejected;
                $accPercent = $total ? ($accepted/$total)*100 : 0;
                $pendingPercent = $total ? ($pending/$total)*100 : 0;
                $rejectPercent = $total ? ($rejected/$total)*100 : 0;
            @endphp

            <div class="bg-white/40 backdrop-blur-xl p-6 rounded-2xl mb-8 shadow">

                <p class="text-sm mb-2">Progress Peserta</p>

                <div class="w-full h-4 bg-white rounded-full overflow-hidden flex">

                    <div class="bg-green-500" style="width: {{ $accPercent }}%"></div>
                    <div class="bg-yellow-400" style="width: {{ $pendingPercent }}%"></div>
                    <div class="bg-red-500" style="width: {{ $rejectPercent }}%"></div>

                </div>

                <div class="flex gap-4 text-xs mt-2">
                    <span>🟢 {{ $accepted }} Accepted</span>
                    <span>🟡 {{ $pending }} Pending</span>
                    <span>🔴 {{ $rejected }} Rejected</span>
                </div>

            </div>

            <!-- ================= FILTER ================= -->
            <div class="flex gap-3 mb-6">

                <button @click="tab='all'" 
                :class="tab=='all' ? 'bg-black text-white' : 'bg-white/40'"
                class="px-4 py-2 rounded-full text-sm">
                    Semua
                </button>

                <button @click="tab='accepted'" 
                :class="tab=='accepted' ? 'bg-green-500 text-white' : 'bg-white/40'"
                class="px-4 py-2 rounded-full text-sm">
                    Accepted
                </button>

                <button @click="tab='pending'" 
                :class="tab=='pending' ? 'bg-yellow-400 text-white' : 'bg-white/40'"
                class="px-4 py-2 rounded-full text-sm">
                    Pending
                </button>

                <button @click="tab='rejected'" 
                :class="tab=='rejected' ? 'bg-red-500 text-white' : 'bg-white/40'"
                class="px-4 py-2 rounded-full text-sm">
                    Rejected
                </button>

            </div>

            <!-- ================= LIST ================= -->
            <div class="space-y-4">

                @foreach($peserta as $user)
                <div x-show="tab=='all' || tab=='{{ $user->status }}'"
                class="bg-white/40 backdrop-blur-xl p-5 rounded-2xl flex justify-between items-center shadow hover:scale-[1.01] transition">

                    <div>
                        <h3 class="font-semibold">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>

                        <span class="text-xs px-3 py-1 rounded-full mt-2 inline-block
                            @if($user->status=='accepted') bg-green-500 text-white
                            @elseif($user->status=='pending') bg-yellow-400 text-white
                            @else bg-red-500 text-white @endif">
                            {{ $user->status }}
                        </span>
                    </div>

                    <!-- ACTION -->
                    @if($user->status == 'pending')
                    <div class="flex gap-2">

                        <form action="/admin/users/{{ $user->id }}/accept" method="POST">
                            @csrf
                            <button class="px-3 py-1 bg-green-500 text-white rounded-lg text-sm">
                                ACC
                            </button>
                        </form>

                        <form action="/admin/users/{{ $user->id }}/reject" method="POST">
                            @csrf
                            <button class="px-3 py-1 bg-red-500 text-white rounded-lg text-sm">
                                Reject
                            </button>
                        </form>

                    </div>
                    @endif

                </div>
                @endforeach

            </div>

        </div>

    </div>

</div>

</body>
</html>