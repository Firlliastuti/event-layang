<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>Leaderboard</title>

@vite(['resources/css/app.css'])

<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    * { -webkit-tap-highlight-color: transparent; }
    body { font-family: 'DM Sans', sans-serif; }
    h1, h2, .rank-num { font-family: 'Syne', sans-serif; }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }
    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .float-1 { animation: float 3.2s ease-in-out infinite; }
    .float-2 { animation: float 2.8s ease-in-out infinite 0.4s; }
    .float-3 { animation: float 3.6s ease-in-out infinite 0.8s; }

    .gold-card {
        background: linear-gradient(135deg, #fef9c3, #fde68a, #fbbf24);
        box-shadow: 0 8px 32px rgba(251,191,36,0.35), 0 2px 8px rgba(0,0,0,0.08);
    }
    .silver-card {
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0, #cbd5e1);
        box-shadow: 0 8px 24px rgba(148,163,184,0.3), 0 2px 8px rgba(0,0,0,0.08);
    }
    .bronze-card {
        background: linear-gradient(135deg, #fef3c7, #fde8b4, #d97706);
        box-shadow: 0 8px 24px rgba(217,119,6,0.25), 0 2px 8px rgba(0,0,0,0.08);
    }

    .podium-crown { font-size: 2rem; display: block; }

    .shimmer-bar {
        background: linear-gradient(90deg, #a855f7 0%, #ec4899 50%, #a855f7 100%);
        background-size: 200% auto;
        animation: shimmer 2s linear infinite;
    }

    .row-me {
        background: linear-gradient(90deg, rgba(168,85,247,0.15), rgba(236,72,153,0.10));
        border: 1.5px solid rgba(168,85,247,0.4);
    }
    .row-normal {
        background: rgba(255,255,255,0.55);
        border: 1px solid rgba(255,255,255,0.6);
    }

    .slide-up { animation: slideUp 0.5s ease forwards; }

    /* Safe area for notch/home bar */
    .safe-bottom { padding-bottom: env(safe-area-inset-bottom, 12px); }
    .safe-top    { padding-top:    env(safe-area-inset-top, 0px); }
</style>

</head>

<body class="bg-gradient-to-br from-violet-50 via-fuchsia-50 to-sky-100 overflow-x-hidden min-h-screen">

<!-- BACKGROUND BLOBS -->
<div class="fixed inset-0 -z-10 pointer-events-none">
    <div class="absolute w-72 h-72 bg-purple-300 blur-3xl opacity-25 top-[-60px] left-[-60px] animate-pulse"></div>
    <div class="absolute w-56 h-56 bg-pink-300 blur-3xl opacity-20 top-1/3 right-[-40px] animate-pulse"></div>
    <div class="absolute w-64 h-64 bg-blue-300 blur-3xl opacity-20 bottom-[-60px] left-1/4 animate-pulse"></div>
</div>

<!-- ===================== STICKY NAVBAR ===================== -->
<nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-xl border-b border-white/50 safe-top">
    <div class="flex items-center justify-between px-4 py-3">

        <!-- Avatar + Greeting -->
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white text-xs font-bold shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <span class="text-sm font-medium text-gray-700 truncate max-w-[120px]">
                {{ auth()->user()->name }}
            </span>
        </div>

        <!-- Nav links -->
        <div class="flex items-center gap-1">
            <a href="/dashboard-user" class="px-3 py-1.5 text-xs text-gray-500 hover:text-gray-800 rounded-full hover:bg-gray-100 transition">Home</a>
            <a href="/lomba"          class="px-3 py-1.5 text-xs text-gray-500 hover:text-gray-800 rounded-full hover:bg-gray-100 transition">Lomba</a>
            <a href="/ranking"        class="px-3 py-1.5 text-xs font-semibold text-white bg-purple-600 rounded-full">Ranking</a>
        </div>

    </div>
</nav>

<!-- ===================== MAIN CONTENT ===================== -->
<main class="px-4 pt-5 pb-6 space-y-6 safe-bottom">

    <!-- HEADER -->
    <div class="slide-up">
        <h1 class="text-xl font-extrabold tracking-tight text-gray-900 leading-tight">
            🏆 {{ $competition->name }}
        </h1>
        <p class="text-sm text-gray-500 mt-0.5">Leaderboard terbaik 🔥</p>
    </div>

    @php
        $maxScore = $submissions->max('score') ?? 1;
    @endphp

    <!-- ============ PODIUM TOP 3 (horizontal scroll on tiny screens) ============ -->
    <div class="slide-up" style="animation-delay:0.1s">

        {{-- Reorder: 2nd | 1st | 3rd for visual podium effect --}}
        @php
            $top = $submissions->take(3)->values();
            $podiumOrder = [1, 0, 2]; // silver, gold, bronze index
        @endphp

        <div class="flex gap-3 items-end justify-center overflow-x-auto pb-1 -mx-4 px-4 snap-x snap-mandatory">

            @foreach($podiumOrder as $podiumIdx)
                @if(isset($top[$podiumIdx]))
                @php $item = $top[$podiumIdx]; @endphp

                <div class="shrink-0 snap-center
                    {{ $podiumIdx === 0 ? 'gold-card float-1 w-[130px] pb-5' : ($podiumIdx === 1 ? 'silver-card float-2 w-[110px]' : 'bronze-card float-3 w-[110px]') }}
                    rounded-2xl p-3.5 text-center">

                    <span class="podium-crown">
                        @if($podiumIdx === 0) 👑
                        @elseif($podiumIdx === 1) 🥈
                        @else 🥉
                        @endif
                    </span>

                    <p class="font-bold text-xs mt-1.5 text-gray-800 truncate leading-tight">
                        {{ $item->user->name }}
                    </p>
                    <p class="text-[10px] text-gray-600 truncate mt-0.5">{{ $item->title }}</p>
                    <p class="mt-2 font-extrabold text-sm
                        {{ $podiumIdx === 0 ? 'text-amber-700' : ($podiumIdx === 1 ? 'text-slate-600' : 'text-amber-800') }}">
                        {{ number_format($item->score) }}
                        <span class="text-[10px] font-normal">pts</span>
                    </p>

                    <!-- mini rank badge -->
                    <div class="mt-2 w-5 h-5 rounded-full bg-white/60 mx-auto flex items-center justify-center text-[10px] font-bold text-gray-700">
                        {{ $podiumIdx + 1 }}
                    </div>

                </div>
                @endif
            @endforeach

        </div>
    </div>

    <!-- ============ FULL LIST ============ -->
    <div class="slide-up" style="animation-delay:0.2s">

        <div class="flex items-center justify-between mb-3">
            <h2 class="font-bold text-sm text-gray-800 tracking-wide uppercase">Semua Peserta</h2>
            <span class="text-xs text-gray-400">{{ $submissions->count() }} peserta</span>
        </div>

        <div class="space-y-2.5">

        @foreach($submissions as $i => $item)
            @php
                $isMe    = auth()->id() == $item->user_id;
                $percent = round(($item->score / $maxScore) * 100);
            @endphp

            <div class="rounded-2xl p-3.5 transition-all duration-300 {{ $isMe ? 'row-me' : 'row-normal' }} backdrop-blur-sm">

                <!-- Top row -->
                <div class="flex items-center gap-3">

                    <!-- Rank -->
                    <div class="rank-num w-7 text-center font-extrabold text-base
                        {{ $i === 0 ? 'text-amber-500' : ($i === 1 ? 'text-slate-400' : ($i === 2 ? 'text-amber-600' : 'text-gray-400')) }}">
                        @if($i < 3)
                            {{ ['🥇','🥈','🥉'][$i] }}
                        @else
                            #{{ $i + 1 }}
                        @endif
                    </div>

                    <!-- Avatar circle -->
                    <div class="w-8 h-8 rounded-full shrink-0 flex items-center justify-center text-xs font-bold text-white
                        {{ $isMe ? 'bg-gradient-to-br from-purple-500 to-pink-500' : 'bg-gradient-to-br from-gray-300 to-gray-400' }}">
                        {{ strtoupper(substr($item->user->name, 0, 1)) }}
                    </div>

                    <!-- Name + title -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <p class="font-semibold text-sm text-gray-900 truncate">{{ $item->user->name }}</p>
                            @if($isMe)
                            <span class="text-[10px] bg-purple-600 text-white px-2 py-0.5 rounded-full font-semibold shrink-0">YOU</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-gray-400 truncate">{{ $item->title }}</p>
                    </div>

                    <!-- Score -->
                    <div class="text-right shrink-0">
                        <span class="font-extrabold text-sm {{ $isMe ? 'text-purple-600' : 'text-gray-700' }}">
                            {{ number_format($item->score) }}
                        </span>
                        <span class="text-[10px] text-gray-400 block">pts</span>
                    </div>

                </div>

                <!-- Progress bar -->
                <div class="mt-2.5 w-full h-1.5 bg-black/5 rounded-full overflow-hidden">
                    <div class="{{ $isMe ? 'shimmer-bar' : 'bg-gradient-to-r from-purple-400 to-pink-400' }} h-full rounded-full transition-all duration-700"
                         style="width: {{ $percent }}%">
                    </div>
                </div>

            </div>
        @endforeach

        </div>
    </div>

    <!-- Logout button at bottom for easy thumb reach -->
    <div class="pt-2 slide-up" style="animation-delay:0.3s">
        <form action="/logout" method="POST">
            @csrf
            <button class="w-full py-3 bg-gray-900 text-white text-sm font-semibold rounded-2xl active:scale-95 transition">
                Logout
            </button>
        </form>
    </div>

</main>

</body>
</html>