<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Karya Peserta</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root{
        --dark:#1a1a2e;
        --glass:rgba(255,255,255,0.58);
    }

    body{
        font-family:'Fredoka',sans-serif;
        background: linear-gradient(180deg, #bfe9ff 0%, #e8f8ff 40%, #d4f5c4 80%, #f0fae8 100%);
        overflow-x:hidden;
        color:var(--dark);
    }

    .glass{
        background:var(--glass);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        border:1px solid rgba(255,255,255,0.55);
        box-shadow:0 8px 32px rgba(0,0,0,0.08);
    }

    .card-hover{
        transition:all .25s ease;
    }

    .card-hover:hover{
        transform:translateY(-6px);
        box-shadow:0 18px 45px rgba(0,0,0,0.12);
    }

    .reveal{
        opacity:0;
        transform:translateY(20px);
        transition:all .5s ease;
    }

    .reveal.visible{
        opacity:1;
        transform:none;
    }

    .cloud{
        position:absolute;
        animation:float 16s ease-in-out infinite;
    }

    @keyframes float{
        0%,100%{transform:translateX(0)}
        50%{transform:translateX(24px)}
    }

    ::-webkit-scrollbar{
        height:8px;
        width:8px;
    }

    ::-webkit-scrollbar-thumb{
        background:rgba(0,0,0,0.12);
        border-radius:999px;
    }
</style>
</head>

<body>

<!-- BACKGROUND -->
<div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">

    <div class="absolute top-10 right-10 w-28 h-28 bg-yellow-300 rounded-full blur-3xl opacity-60"></div>

    <div class="absolute -top-20 -left-20 w-[400px] h-[400px] bg-sky-300 opacity-30 blur-3xl rounded-full"></div>

    <div class="absolute bottom-[-100px] right-[-100px] w-[420px] h-[420px] bg-green-200 opacity-30 blur-3xl rounded-full"></div>

    <div class="absolute top-20 left-10 text-4xl opacity-60 cloud">☁️</div>
    <div class="absolute top-56 right-16 text-3xl opacity-50 cloud" style="animation-delay:2s">☁️</div>
    <div class="absolute bottom-24 left-1/3 text-2xl opacity-40 cloud" style="animation-delay:4s">☁️</div>

    <div class="absolute top-24 right-1/4 text-2xl animate-bounce">🪁</div>
    <div class="absolute bottom-24 right-20 text-xl animate-bounce delay-300">🪁</div>

</div>

<div class="min-h-screen relative z-10">

<!-- NAVBAR -->
<nav class="sticky top-0 z-50
            bg-white/70
            backdrop-blur-xl
            border-b border-white/50
            shadow-[0_8px_30px_rgba(0,0,0,0.06)]">

    <div class="max-w-7xl mx-auto px-4 md:px-8 py-4 flex items-center justify-between">

        <div>
            <h1 class="font-bold text-lg md:text-xl text-[#1a1a2e]">
                {{ auth()->user()->name }} 👋
            </h1>

            <p class="text-sm text-gray-500">
                Penilaian karya peserta
            </p>
        </div>

        <div class="flex items-center gap-2 md:gap-3">

            <a href="/juri"
               class="px-4 py-2 rounded-full bg-[#1a1a2e] text-white text-sm font-semibold">
               Dashboard
            </a>

            <a href="/juri/ranking"
               class="px-4 py-2 rounded-full text-sm font-semibold text-gray-600 hover:bg-black/5 transition">
               Ranking
            </a>

            <form action="/logout" method="POST">
                @csrf

                <button class="px-5 py-2 rounded-full bg-red-500 text-white text-sm font-semibold hover:opacity-90 transition">
                    Logout
                </button>
            </form>

        </div>

    </div>

</nav>

<!-- CONTENT -->
<div class="max-w-7xl mx-auto px-4 md:px-8 py-8 space-y-8">

    <!-- HEADER -->
    <div class="reveal">

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">

            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-[#1a1a2e]">
                    🎨 {{ $competition->name }}
                </h2>

                <p class="text-gray-500 mt-2">
                    Daftar karya yang dikumpulkan peserta
                </p>
            </div>

            <a href="/juri"
               class="w-fit px-5 py-2.5 rounded-full glass text-sm font-semibold text-gray-700 hover:bg-white/80 transition">
               ← Kembali
            </a>

        </div>

    </div>

    <!-- GRID -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

        @foreach($submissions as $item)

        @php
            $isScored = $item->scores->where('juri_id', auth()->id())->first();
            $avgScore = $item->scores->avg('score');
            $totalJuri = $item->scores->count();
        @endphp

        <div class="glass rounded-[28px] overflow-hidden card-hover group reveal">

            <!-- IMAGE -->
            <div class="relative overflow-hidden">

                <img src="{{ asset('storage/'.$item->photo) }}"
                     class="w-full h-56 object-cover group-hover:scale-105 transition duration-500">

                <!-- STATUS -->
                <div class="absolute top-4 left-4">

                    @if($isScored)

                    <span class="px-3 py-1 rounded-full bg-green-500 text-white text-xs font-semibold shadow-lg">
                        ✔ Sudah Dinilai
                    </span>

                    @else

                    <span class="px-3 py-1 rounded-full bg-red-500 text-white text-xs font-semibold shadow-lg">
                        ⏳ Belum Dinilai
                    </span>

                    @endif

                </div>

            </div>

            <!-- CONTENT -->
            <div class="p-5 flex flex-col">

                <!-- TITLE -->
                <h3 class="text-lg font-bold text-[#1a1a2e] line-clamp-1">
                    {{ $item->title }}
                </h3>

                <!-- USER -->
                <p class="text-sm text-gray-500 mt-1">
                    👤 {{ $item->user->name }}
                </p>

                <!-- STATS -->
                <div class="flex items-center justify-between mt-5 pt-4 border-t border-black/5">

                    <div>
                        <p class="text-xs text-gray-400">
                            Average Score
                        </p>

                        <p class="text-lg font-bold text-[#1a1a2e]">
                            ⭐ {{ $avgScore ? number_format($avgScore,1) : '-' }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-xs text-gray-400">
                            Total Juri
                        </p>

                        <p class="text-lg font-bold text-[#1a1a2e]">
                            {{ $totalJuri }}
                        </p>
                    </div>

                </div>

                <!-- BUTTON -->
                <a href="/juri/nilai/{{ $item->id }}"
                   class="mt-5 w-full py-3 rounded-2xl bg-[#1a1a2e] text-white text-sm font-semibold text-center hover:opacity-90 transition">

                    {{ $isScored ? 'Edit Nilai' : 'Beri Nilai' }}

                </a>

            </div>

        </div>

        @endforeach

    </div>

</div>

</div>

<script>
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if(entry.isIntersecting){
            entry.target.classList.add('visible');
        }
    });
},{
    threshold:0.1
});

document.querySelectorAll('.reveal').forEach(el => {
    observer.observe(el);
});
</script>

</body>
</html>