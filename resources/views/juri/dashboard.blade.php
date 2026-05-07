<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Juri Dashboard</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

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
        transform:translateY(-4px);
        box-shadow:0 14px 36px rgba(0,0,0,0.12);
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
<nav class="sticky top-0 z-50 glass border-b border-white/40">

    <div class="max-w-7xl mx-auto px-4 md:px-8 py-4 flex items-center justify-between">

        <div>
            <h1 class="font-bold text-lg md:text-xl text-[#1a1a2e]">
                Hello, {{ auth()->user()->name }} 👋
            </h1>

            <p class="text-sm text-gray-500">
                Welcome back judge panel
            </p>
        </div>

        <div class="flex items-center gap-2 md:gap-3">

            <a href="/juri"
               class="px-4 py-2 rounded-full bg-[#1a1a2e] text-white text-sm font-semibold">
               Home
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
<div class="max-w-7xl mx-auto px-4 md:px-8 py-8 space-y-10">

    <!-- HEADER -->
    <div class="reveal">
        <h2 class="text-3xl md:text-4xl font-bold text-[#1a1a2e]">
            Dashboard Juri 🏆
        </h2>

        <p class="text-gray-500 mt-2">
            Kelola penilaian lomba dengan lebih mudah
        </p>
    </div>

    <!-- STATS -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 md:gap-5">

        <div class="glass rounded-[26px] p-5 text-center card-hover reveal">

            <div class="text-3xl mb-3">👥</div>

            <div class="text-3xl font-bold text-[#1a1a2e]">
                {{ $totalPeserta }}
            </div>

            <div class="text-sm text-gray-500 mt-1">
                Peserta
            </div>

        </div>

        <div class="glass rounded-[26px] p-5 text-center card-hover reveal">

            <div class="text-3xl mb-3">📁</div>

            <div class="text-3xl font-bold text-[#1a1a2e]">
                {{ $totalKarya }}
            </div>

            <div class="text-sm text-gray-500 mt-1">
                Karya
            </div>

        </div>

        <div class="glass rounded-[26px] p-5 text-center card-hover reveal">

            <div class="text-3xl mb-3">🏆</div>

            <div class="text-3xl font-bold text-[#1a1a2e]">
                {{ $totalLomba }}
            </div>

            <div class="text-sm text-gray-500 mt-1">
                Lomba
            </div>

        </div>

        <div class="glass rounded-[26px] p-5 text-center card-hover reveal">

            <div class="text-3xl mb-3">✅</div>

            <div class="text-3xl font-bold text-green-600">
                {{ $sudahDinilai }}
            </div>

            <div class="text-sm text-gray-500 mt-1">
                Dinilai
            </div>

        </div>

        <div class="glass rounded-[26px] p-5 text-center card-hover reveal">

            <div class="text-3xl mb-3">⏳</div>

            <div class="text-3xl font-bold text-red-500">
                {{ $belumDinilai }}
            </div>

            <div class="text-sm text-gray-500 mt-1">
                Pending
            </div>

        </div>

    </div>

    <!-- LOMBA -->
    <div class="space-y-5 reveal">

        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold text-[#1a1a2e]">
                    Semua Lomba 🪁
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Pilih lomba untuk melihat karya peserta
                </p>
            </div>

            <span class="text-sm text-gray-500">
                {{ $lomba->count() }} lomba
            </span>

        </div>

        <!-- GRID -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

            @foreach($lomba as $item)

            <a href="/juri/karya/{{ $item->id }}"
               class="glass rounded-[28px] overflow-hidden card-hover group reveal">

                <!-- TOP -->
                <div class="h-2 bg-gradient-to-r from-sky-400 via-blue-400 to-green-300"></div>

                <!-- CONTENT -->
                <div class="p-5 flex flex-col h-full">

                    <!-- ICON -->
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-sky-200 to-green-100
                                flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition">

                        🪁

                    </div>

                    <!-- TITLE -->
                    <h3 class="text-lg font-bold text-[#1a1a2e] line-clamp-1">
                        {{ $item->name }}
                    </h3>

                    <!-- DESC -->
                    <p class="text-sm text-gray-500 leading-relaxed mt-2 line-clamp-3 flex-1">
                        {{ $item->description ?? 'Lomba menarik menanti kamu!' }}
                    </p>

                    <!-- STATS -->
                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-black/5">

                        <div class="flex items-center gap-1 text-sm text-gray-500">
                            👥
                            <span>{{ $item->participants_count }}</span>
                        </div>

                        <div class="flex items-center gap-1 text-sm text-gray-500">
                            📁
                            <span>{{ $item->submissions_count }}</span>
                        </div>

                    </div>

                </div>

            </a>

            @endforeach

        </div>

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