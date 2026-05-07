<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Selesai Menilai | Juri Panel</title>

    @vite(['resources/css/app.css'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-gradient-to-br from-purple-100 to-blue-100 overflow-x-hidden font-sans text-slate-900 flex flex-col">

<div class="fixed inset-0 -z-10">
    <div class="absolute w-[500px] h-[500px] bg-purple-300 blur-[120px] opacity-30 top-[-100px] left-[-100px]"></div>
    <div class="absolute w-[400px] h-[400px] bg-blue-300 blur-[120px] opacity-30 bottom-[-100px] right-[-100px]"></div>
</div>

<nav class="sticky top-0 z-50 w-full px-4 pt-6">
    <div class="mx-auto max-w-xl">
        <div class="rounded-full border border-white/70 bg-white/40 p-2 shadow-lg backdrop-blur-xl transition-all duration-300">
            <div class="flex items-center justify-between px-4 py-1">
                
                <div class="flex items-center gap-2">
                    <span class="text-xl">🎯</span>
                    <h1 class="text-sm font-bold tracking-tight text-slate-800">Juri Panel</h1>
                </div>

                <div class="flex items-center gap-4">
                    <a href="/juri" class="group flex items-center gap-2 rounded-full bg-slate-900 px-5 py-2 text-xs font-bold text-white shadow-md transition-all hover:bg-slate-800 active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</nav>

<main class="mx-auto flex w-full max-w-xl flex-1 flex-col items-center justify-center px-4 py-12">

    <section class="w-full rounded-[40px] border border-white/80 bg-white/70 p-8 shadow-2xl shadow-purple-200/40 backdrop-blur-2xl transition-all duration-500 sm:p-10">

        <div class="mb-8 text-center">
            <div class="relative mx-auto mb-6 inline-flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-tr from-violet-100 to-white text-6xl shadow-inner">
                <span class="relative z-10 animate-bounce">🎉</span>
                <div class="absolute inset-0 animate-pulse rounded-full bg-violet-200 opacity-30"></div>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">
                Penilaian Selesai!
            </h2>
            <div class="mx-auto mt-3 h-1.5 w-12 rounded-full bg-slate-900/10"></div>
        </div>

        <div class="mb-10 text-center">
            <p class="text-lg leading-relaxed text-slate-600">
                Luar biasa! Semua karya pada kompetisi:
                <span class="mt-2 block text-xl font-bold text-slate-900">
                    {{ $competition->name }}
                </span>
                telah berhasil dinilai sepenuhnya.
            </p>
        </div>

        <div class="mb-10 rounded-3xl border border-white bg-white/50 p-6 text-center shadow-sm">
            <span class="text-xs font-black uppercase tracking-widest text-slate-400">Total Portofolio</span>
            <div class="mt-1 flex items-baseline justify-center gap-2">
                <span class="text-5xl font-black text-slate-900">{{ $total }}</span>
                <span class="text-lg font-bold text-slate-400">KARYA</span>
            </div>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row">
            <a href="/juri" class="flex-1 inline-flex items-center justify-center rounded-2xl bg-slate-900 px-8 py-4 text-sm font-bold text-white shadow-xl transition-all hover:bg-slate-800 active:scale-95">
                Dashboard
            </a>
            <a href="/juri/karya/{{ $competition->id }}" class="flex-1 inline-flex items-center justify-center rounded-2xl border-2 border-slate-200 bg-white px-8 py-4 text-sm font-bold text-slate-700 transition-all hover:border-slate-400 active:scale-95">
                Lihat Karya
            </a>
        </div>

    </section>

</main>

<footer class="py-10 text-center">
    <p class="text-sm font-medium text-slate-400">
        &copy; {{ date('Y') }} Juri Panel • Festival Layang 2026
    </p>
</footer>

</body>
</html>