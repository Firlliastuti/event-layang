<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Leaderboard</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root{
        --dark:#1a1a2e;
    }

    body{
        font-family:'Fredoka',sans-serif;
        background: linear-gradient(180deg, #bfe9ff 0%, #e8f8ff 40%, #d4f5c4 80%, #f0fae8 100%);
        min-height:100vh;
        overflow-x:hidden;
        color:var(--dark);
    }

    .glass{
        background:rgba(255,255,255,0.68);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        border:1px solid rgba(255,255,255,0.55);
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
        50%{transform:translateX(30px)}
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
<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">

    <div class="absolute top-10 right-10 w-24 h-24 rounded-full bg-yellow-300 blur-2xl opacity-70"></div>

    <div class="absolute -top-20 -left-20 w-[420px] h-[420px] bg-sky-300 opacity-30 blur-3xl rounded-full"></div>

    <div class="absolute bottom-[-100px] right-[-100px] w-[420px] h-[420px] bg-green-200 opacity-30 blur-3xl rounded-full"></div>

    <div class="absolute top-20 left-10 text-4xl opacity-60 cloud">☁️</div>
    <div class="absolute top-60 right-20 text-3xl opacity-50 cloud" style="animation-delay:2s">☁️</div>
    <div class="absolute bottom-20 left-1/4 text-2xl opacity-40 cloud" style="animation-delay:4s">☁️</div>

    <div class="absolute top-24 right-1/4 text-2xl animate-bounce">🪁</div>
    <div class="absolute bottom-32 right-12 text-xl animate-bounce delay-300">🪁</div>

</div>

<div class="relative z-10">

<!-- NAVBAR -->
<nav class="sticky top-0 z-50 px-4 md:px-8 py-4">

    <div class="glass rounded-[28px] border border-white/50">

        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">

            <div>
                <h1 class="font-bold text-lg text-[#1a1a2e]">
                    Halo, {{ auth()->user()->name }} 👋
                </h1>

                <p class="text-sm text-gray-500">
                    Festival Layang 2026
                </p>
            </div>

            <div class="flex items-center gap-2">

                <a href="/dashboard-user"
                   class="px-4 py-2 rounded-full text-sm font-semibold text-gray-600 hover:bg-black/5 transition">
                   Home
                </a>

                <a href="/lomba"
                   class="px-4 py-2 rounded-full text-sm font-semibold text-gray-600 hover:bg-black/5 transition">
                   Lomba
                </a>

                <a href="/ranking"
                   class="px-4 py-2 rounded-full bg-[#1a1a2e] text-white text-sm font-semibold">
                   Ranking
                </a>

            </div>

        </div>

    </div>

</nav>

<!-- MAIN -->
<main class="max-w-6xl mx-auto px-4 py-6 md:py-8">

    <!-- HEADER -->
    <div class="mb-8 reveal">

        <h1 class="text-3xl md:text-4xl font-bold text-[#1a1a2e]">
            🏆 {{ $competition->name }}
        </h1>

        <p class="text-gray-500 mt-2">
            Leaderboard terbaik festival layang 2026
        </p>

    </div>

    <!-- TOP 3 -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-10">

        @foreach($submissions->take(3) as $i => $item)

        <div class="glass rounded-[30px] p-6 text-center card-hover reveal
            {{ $i == 0 ? 'md:-translate-y-3' : '' }}">

            <!-- MEDAL -->
            <div class="text-5xl mb-4">

                @if($i == 0)
                    👑
                @elseif($i == 1)
                    🥈
                @else
                    🥉
                @endif

            </div>

            <!-- AVATAR -->
            <div class="w-20 h-20 mx-auto rounded-full flex items-center justify-center
                text-white text-2xl font-bold mb-5
                {{ $i == 0 ? 'bg-yellow-400' :
                   ($i == 1 ? 'bg-slate-400' : 'bg-orange-400') }}">

                {{ strtoupper(substr($item->user->name, 0, 1)) }}

            </div>

            <!-- NAME -->
            <h2 class="font-bold text-xl text-[#1a1a2e] truncate">
                {{ $item->user->name }}
            </h2>

            <!-- TITLE -->
            <p class="text-sm text-gray-500 truncate mt-2">
                {{ $item->title }}
            </p>

            <!-- BADGE -->
            <div class="mt-6">

                <span class="px-4 py-2 rounded-full bg-white/70 text-sm font-semibold text-[#1a1a2e]">
                    Top Participant ✨
                </span>

            </div>

        </div>

        @endforeach

    </div>

    <!-- LIST -->
    <div class="space-y-4">

        <div class="flex items-center justify-between mb-3 reveal">

            <h2 class="text-xl font-bold text-[#1a1a2e]">
                Semua Peserta
            </h2>

            <span class="text-sm text-gray-500">
                {{ $submissions->count() }} peserta
            </span>

        </div>

        @foreach($submissions as $i => $item)

        @php
            $isMe = auth()->id() == $item->user_id;
        @endphp

        <div class="glass rounded-[26px] p-4 md:p-5 card-hover reveal
            {{ $isMe ? 'ring-2 ring-[#1a1a2e]/20' : '' }}">

            <div class="flex items-center gap-4">

                <!-- RANK -->
                <div class="w-10 text-center shrink-0">

                    <div class="font-bold text-lg text-[#1a1a2e]">

                        @if($i == 0)
                            🥇
                        @elseif($i == 1)
                            🥈
                        @elseif($i == 2)
                            🥉
                        @else
                            #{{ $i + 1 }}
                        @endif

                    </div>

                </div>

                <!-- AVATAR -->
                <div class="w-14 h-14 rounded-full flex items-center justify-center
                    text-white font-bold text-lg shrink-0
                    {{ $isMe ? 'bg-[#1a1a2e]' : 'bg-gray-400' }}">

                    {{ strtoupper(substr($item->user->name, 0, 1)) }}

                </div>

                <!-- INFO -->
                <div class="flex-1 min-w-0">

                    <div class="flex items-center gap-2 flex-wrap">

                        <h3 class="font-bold text-[#1a1a2e] truncate">
                            {{ $item->user->name }}
                        </h3>

                        @if($isMe)

                        <span class="text-[10px] px-2 py-1 rounded-full bg-[#1a1a2e] text-white font-semibold">
                            YOU
                        </span>

                        @endif

                    </div>

                    <p class="text-sm text-gray-500 truncate mt-1">
                        {{ $item->title }}
                    </p>

                </div>

                <!-- STATUS -->
                <div class="shrink-0">

                    <span class="px-3 py-2 rounded-full bg-white/70 text-xs font-semibold text-[#1a1a2e]">
                        Finalist
                    </span>

                </div>

            </div>

        </div>

        @endforeach

    </div>

    <!-- LOGOUT -->
    <div class="mt-10 reveal">

        <form action="/logout" method="POST">
            @csrf

            <button
                class="w-full md:w-auto px-8 py-3 rounded-full bg-[#1a1a2e] text-white font-semibold hover:opacity-90 transition">
                Logout
            </button>

        </form>

    </div>

</main>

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