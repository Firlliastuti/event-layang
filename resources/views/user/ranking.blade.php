<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ranking</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    * { -webkit-tap-highlight-color: transparent; box-sizing: border-box; }

    body { font-family: 'Outfit', sans-serif; }

    .card-hover {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .card-hover:active {
        transform: scale(0.985);
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    }

    .nav-scroll::-webkit-scrollbar { display: none; }
    .nav-scroll { -ms-overflow-style: none; scrollbar-width: none; }

    .img-zoom { transition: transform 0.5s ease; }
    .card-hover:active .img-zoom { transform: scale(1.04); }

    @media (min-width: 640px) {
        .competition-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
    }

    @media (min-width: 1024px) {
        .competition-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
</style>

</head>

<body class="bg-slate-50 overflow-x-hidden min-h-screen">

<!-- BACKGROUND — subtle dot pattern, full light -->
<div class="fixed inset-0 -z-10 bg-gradient-to-br from-sky-50 via-white to-indigo-50">
    <!-- Soft accent blobs -->
    <div class="absolute w-[400px] h-[400px] rounded-full bg-sky-100 opacity-60 top-[-120px] right-[-80px]"></div>
    <div class="absolute w-[300px] h-[300px] rounded-full bg-indigo-100 opacity-50 bottom-[-80px] left-[-60px]"></div>
</div>

<div class="min-h-screen flex flex-col">

    <!-- ===== NAVBAR ===== -->
    <div class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-100 shadow-sm">

        <!-- Row 1: Greeting + Logout -->
        <div class="flex justify-between items-center px-5 pt-4 pb-2">
            <div class="text-sm font-semibold text-slate-800">
                Halo, {{ auth()->user()->name }} 👋
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button class="px-4 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600
                rounded-full text-xs font-semibold border border-slate-200
                active:scale-95 transition">
                    Logout
                </button>
            </form>
        </div>

        <!-- Row 2: Nav pills -->
        <div class="nav-scroll flex gap-2 overflow-x-auto px-5 pb-3">
            <a href="/dashboard-user"
            class="flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-medium
            text-slate-400 bg-slate-100 border border-slate-200
            active:scale-95 transition">
                Home
            </a>
            <a href="/lomba"
            class="flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-medium
            text-slate-400 bg-slate-100 border border-slate-200
            active:scale-95 transition">
                Lomba
            </a>
            <a href="/ranking"
            class="flex-shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold
            text-white bg-sky-500 border border-sky-500
            active:scale-95 transition shadow-sm shadow-sky-200">
                Ranking
            </a>
        </div>

    </div>

    <!-- ===== CONTENT ===== -->
    <div class="flex-1 px-4 py-5 space-y-5">

        <!-- TITLE -->
        <div class="px-1 pt-1">
            <h1 class="text-xl font-bold text-slate-900">🏆 Leaderboard Lomba</h1>
            <p class="text-xs text-slate-400 mt-0.5">Lihat siapa yang jadi juara 😏</p>
        </div>

        <!-- CARDS -->
        <div class="competition-grid flex flex-col gap-4">

            @forelse($competitions as $item)

            <div class="card-hover bg-white rounded-2xl overflow-hidden
            border border-slate-100 shadow-sm">

                <!-- IMAGE -->
                <div class="relative overflow-hidden">
                    <img
                        src="{{ asset('storage/'.$item->image) }}"
                        alt="{{ $item->name }}"
                        class="img-zoom w-full h-44 object-cover"
                        loading="lazy"
                    >

                    <!-- STATUS BADGE -->
                    @if($item->is_published)
                    <div class="absolute top-3 left-3 text-xs px-3 py-1 rounded-full
                    font-semibold bg-emerald-100 text-emerald-700 border border-emerald-200">
                        PUBLISHED
                    </div>
                    @else
                    <div class="absolute top-3 left-3 text-xs px-3 py-1 rounded-full
                    font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                        LOCKED
                    </div>
                    @endif

                    <!-- Subtle bottom fade -->
                    <div class="absolute inset-x-0 bottom-0 h-10
                    bg-gradient-to-t from-black/10 to-transparent"></div>
                </div>

                <!-- CONTENT -->
                <div class="p-4 space-y-2">

                    <h3 class="font-bold text-base text-slate-900 leading-snug">
                        {{ $item->name }}
                    </h3>

                    <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                        {{ $item->description }}
                    </p>

                    <!-- TOP USER -->
                    @if($item->topUser)
                    <div class="flex items-center gap-1.5 text-xs">
                        <span>🥇</span>
                        <span class="text-slate-500">{{ $item->topUser->name }}</span>
                        <span class="font-semibold text-slate-700">
                            ({{ $item->topScore }} pts)
                        </span>
                    </div>
                    @endif

                    <!-- BUTTON -->
                    @if($item->is_published)

                    <a href="/ranking/{{ $item->id }}"
                    class="block text-center w-full mt-1
                    bg-sky-500 hover:bg-sky-600 text-white
                    py-2.5 rounded-xl text-sm font-semibold
                    shadow-sm shadow-sky-100
                    active:scale-95 transition">
                        Lihat Leaderboard
                    </a>

                    @else

                    <button disabled
                    class="w-full mt-1 bg-slate-100 text-slate-400
                    py-2.5 rounded-xl text-sm font-medium
                    border border-slate-200 cursor-not-allowed">
                        Belum Tersedia
                    </button>

                    @endif

                </div>

            </div>

            @empty

            <!-- EMPTY STATE -->
            <div class="col-span-full flex flex-col items-center justify-center
            py-16 text-center bg-white rounded-2xl border border-slate-100">
                <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center
                justify-center text-3xl mb-4 border border-slate-100">
                    🏆
                </div>
                <p class="text-slate-600 text-sm font-semibold">Belum ada ranking tersedia</p>
                <p class="text-slate-400 text-xs mt-1">Pantau terus ya!</p>
            </div>

            @endforelse

        </div>

    </div>

    <div class="h-6"></div>

</div>

</body>
</html>