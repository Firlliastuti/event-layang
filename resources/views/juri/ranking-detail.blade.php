<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ranking Juri</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root{
        --dark:#1a1a2e;
        --glass:rgba(255,255,255,0.60);
    }

    body{
        font-family:'Fredoka',sans-serif;
        background:linear-gradient(180deg,#bfe9ff 0%,#e8f8ff 40%,#d4f5c4 80%,#f0fae8 100%);
        overflow-x:hidden;
        color:var(--dark);
    }

    .glass{
        background:rgba(255,255,255,0.72);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        border:1px solid rgba(255,255,255,0.60);
        box-shadow:0 8px 32px rgba(0,0,0,0.08);
    }

    .card-hover{
        transition:all .25s ease;
    }

    .card-hover:hover{
        transform:translateY(-4px);
        box-shadow:0 16px 40px rgba(0,0,0,0.12);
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
        animation:float 18s ease-in-out infinite;
    }

    @keyframes float{
        0%,100%{transform:translateX(0)}
        50%{transform:translateX(26px)}
    }

    ::-webkit-scrollbar{
        width:8px;
        height:8px;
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

    <div class="absolute -top-20 -left-20 w-[420px] h-[420px] bg-sky-300 opacity-30 blur-3xl rounded-full"></div>

    <div class="absolute bottom-[-100px] right-[-100px] w-[420px] h-[420px] bg-green-200 opacity-30 blur-3xl rounded-full"></div>

    <div class="absolute top-20 left-10 text-4xl opacity-60 cloud">☁️</div>
    <div class="absolute top-52 right-20 text-3xl opacity-50 cloud" style="animation-delay:2s">☁️</div>
    <div class="absolute bottom-20 left-1/3 text-2xl opacity-40 cloud" style="animation-delay:4s">☁️</div>

    <div class="absolute top-24 right-1/4 text-2xl animate-bounce">🪁</div>
    <div class="absolute bottom-28 right-20 text-xl animate-bounce delay-300">🪁</div>

</div>

<div class="min-h-screen relative z-10">

<!-- NAVBAR -->
<nav class="sticky top-0 z-50 px-4 md:px-8 py-4">

    <div class="glass rounded-[28px] border border-white/50">

        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <div>
                <h1 class="text-xl md:text-2xl font-bold text-[#1a1a2e]">
                    🎯 Ranking Juri
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Leaderboard hasil penilaian karya
                </p>
            </div>

            <a href="/juri"
               class="px-5 py-2 rounded-full bg-[#1a1a2e] text-white text-sm font-semibold hover:opacity-90 transition">
                ← Dashboard
            </a>

        </div>

    </div>

</nav>

<!-- MAIN -->
<div class="max-w-7xl mx-auto px-4 md:px-8 py-8 space-y-10">

    <!-- TITLE -->
    <div class="reveal">

        <h2 class="text-3xl md:text-4xl font-bold text-[#1a1a2e]">
            🏆 {{ $competition->name }}
        </h2>

        <p class="text-gray-500 mt-2">
            Ranking karya terbaik berdasarkan nilai juri
        </p>

    </div>

    <!-- TOP 3 -->
    <div class="grid md:grid-cols-3 gap-6">

        @foreach($submissions->take(3) as $index => $item)

        @php
            $avgScore = $item->scores->avg('score');
        @endphp

        <div class="glass rounded-[30px] overflow-hidden card-hover reveal
            {{ $index == 0 ? 'md:-translate-y-4' : '' }}">

            <!-- TOP BAR -->
            <div class="h-2
                {{ $index == 0 ? 'bg-gradient-to-r from-yellow-300 to-amber-500' :
                   ($index == 1 ? 'bg-gradient-to-r from-slate-300 to-slate-500' :
                   'bg-gradient-to-r from-orange-300 to-orange-500') }}">
            </div>

            <div class="p-6 text-center">

                <!-- MEDAL -->
                <div class="text-5xl mb-4">
                    @if($index == 0)
                        👑
                    @elseif($index == 1)
                        🥈
                    @else
                        🥉
                    @endif
                </div>

                <!-- PHOTO -->
                <div class="relative w-28 h-28 mx-auto mb-5">

                    <img src="{{ asset('storage/'.$item->photo) }}"
                         class="w-full h-full object-cover rounded-[24px] shadow-lg">

                    <div class="absolute -bottom-2 -right-2 w-9 h-9 rounded-full bg-white shadow flex items-center justify-center text-sm font-bold text-[#1a1a2e]">
                        #{{ $index + 1 }}
                    </div>

                </div>

                <!-- TITLE -->
                <h3 class="font-bold text-xl text-[#1a1a2e] line-clamp-1">
                    {{ $item->title }}
                </h3>

                <!-- USER -->
                <p class="text-sm text-gray-500 mt-1">
                    {{ $item->user->name }}
                </p>

                <!-- SCORE -->
                <div class="mt-5">

                    <div class="text-4xl font-bold text-[#1a1a2e]">
                        {{ number_format($avgScore ?? 0, 1) }}
                    </div>

                    <span class="text-sm text-gray-500">
                        points
                    </span>

                </div>

            </div>

        </div>

        @endforeach

    </div>

    <!-- LIST -->
    <div class="space-y-4">

        <div class="flex items-center justify-between reveal">

            <h2 class="text-2xl font-bold text-[#1a1a2e]">
                Semua Ranking ✨
            </h2>

            <span class="text-sm text-gray-500">
                {{ $submissions->count() }} karya
            </span>

        </div>

        @foreach($submissions as $index => $item)

        @php
            $avgScore = $item->scores->avg('score');
        @endphp

        <div class="glass rounded-[28px] p-4 md:p-5 card-hover reveal">

            <div class="flex items-center gap-4">

                <!-- RANK -->
                <div class="w-12 text-center shrink-0">

                    <div class="text-2xl font-bold">

                        @if($index == 0)
                            🥇
                        @elseif($index == 1)
                            🥈
                        @elseif($index == 2)
                            🥉
                        @else
                            <span class="text-lg text-[#1a1a2e]">
                                #{{ $index + 1 }}
                            </span>
                        @endif

                    </div>

                </div>

                <!-- IMAGE -->
                <img src="{{ asset('storage/'.$item->photo) }}"
                     class="w-16 h-16 object-cover rounded-2xl shadow-md shrink-0">

                <!-- INFO -->
                <div class="flex-1 min-w-0">

                    <h3 class="font-bold text-[#1a1a2e] text-lg truncate">
                        {{ $item->title }}
                    </h3>

                    <p class="text-sm text-gray-500 truncate mt-1">
                        {{ $item->user->name }}
                    </p>

                    <!-- PROGRESS -->
                    <div class="mt-3 h-2 rounded-full bg-black/5 overflow-hidden">

                        <div class="h-full rounded-full bg-gradient-to-r from-sky-400 to-green-300"
                             style="width: {{ min(($avgScore ?? 0), 100) }}%">
                        </div>

                    </div>

                </div>

                <!-- SCORE -->
                <div class="text-right shrink-0">

                    <div class="text-2xl font-bold text-[#1a1a2e]">
                        {{ number_format($avgScore ?? 0, 1) }}
                    </div>

                    <span class="text-xs text-gray-500">
                        points
                    </span>

                </div>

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