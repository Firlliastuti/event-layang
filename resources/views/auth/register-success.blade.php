<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Outfit', sans-serif; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes popIn {
            0%   { transform: scale(0.5); opacity: 0; }
            70%  { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }

        .animate-fadeup {
            animation: fadeUp 0.6s ease forwards;
        }
        .animate-popin {
            animation: popIn 0.5s ease forwards;
        }

        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.25s; opacity: 0; }
        .delay-3 { animation-delay: 0.4s; opacity: 0; }
        .delay-4 { animation-delay: 0.55s; opacity: 0; }
    </style>
</head>

<body class="min-h-screen overflow-x-hidden">

    <!-- BACKGROUND -->
    <div class="fixed inset-0 -z-10">
        <img
            src="{{ asset('assets/bg.jpg') }}"
            alt=""
            class="w-full h-full object-cover"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-white/70 via-white/30 to-white/70 backdrop-blur-sm"></div>
    </div>

    <!-- CONTENT -->
    <div class="min-h-screen flex items-center justify-center px-5 py-10">

        <!-- CARD -->
        <div class="w-full max-w-md rounded-[28px] bg-white/70 backdrop-blur-xl
        px-6 py-10 text-center shadow-[0_16px_48px_rgba(0,0,0,0.15)]
        border border-white/80">

            <!-- ICON SUKSES -->
            <div class="animate-popin flex items-center justify-center
            w-16 h-16 mx-auto mb-6 rounded-full bg-green-100">
                <svg class="w-8 h-8 text-green-600"
                fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round"
                viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>

            <!-- LABEL KECIL -->
            <p class="animate-fadeup delay-1 text-xs font-semibold tracking-widest
            text-green-500 uppercase mb-2">
                Pendaftaran Berhasil
            </p>

            <!-- TITLE -->
            <h1 class="animate-fadeup delay-2 text-2xl font-bold text-gray-900 mb-3 leading-snug">
                Selamat, {{ session('name') }}! 👋
            </h1>

            <!-- TEKS UTAMA -->
            <p class="animate-fadeup delay-2 text-gray-700 text-sm leading-relaxed mb-3">
                Terima kasih telah mendaftar dalam lomba layang-layang.
            </p>

            <!-- TEKS SEKUNDER -->
            <p class="animate-fadeup delay-3 text-gray-500 text-sm leading-relaxed mb-8">
                Akun kamu sedang diverifikasi oleh admin. Mohon tunggu hingga
                akun kamu di-ACC sebelum bisa mengirim karya.
            </p>

            <!-- BUTTON -->
            <a href="/"
            class="animate-fadeup delay-4 inline-flex items-center justify-center
            w-full rounded-full bg-gray-900 px-6 py-3.5 text-sm font-semibold
            text-white shadow-md active:scale-95 transition">
                Kembali ke Beranda
            </a>

        </div>

    </div>

</body>
</html>