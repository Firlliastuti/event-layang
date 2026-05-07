<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Berhasil</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 font-sans">

<!-- GLOW -->
<div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute w-[500px] h-[500px] bg-purple-300 rounded-full blur-3xl opacity-30 animate-pulse top-[-100px] left-[-100px]"></div>
    <div class="absolute w-[400px] h-[400px] bg-blue-300 rounded-full blur-3xl opacity-30 animate-pulse bottom-[-100px] right-[-100px]"></div>
</div>

<div class="min-h-screen flex items-center justify-center px-6">

    <div class="bg-white/40 backdrop-blur-2xl p-10 rounded-3xl shadow-xl text-center max-w-md w-full animate-fade-in">

        <!-- ICON -->
        <div class="text-6xl mb-4 animate-bounce">🎉</div>

        <!-- TEXT -->
        <h1 class="text-2xl font-bold mb-2">
            Upload Berhasil!
        </h1>

        <p class="text-gray-600 mb-6 text-sm">
            Karya kamu sudah berhasil dikirim dan akan dinilai oleh juri.
        </p>

        <!-- BUTTON -->
        <div class="flex flex-col gap-3">

            <a href="/dashboard-user"
            class="w-full bg-black text-white py-2 rounded-xl hover:scale-105 transition">
                Kembali ke Dashboard
            </a>

            <a href="/lomba"
            class="w-full bg-white/60 py-2 rounded-xl hover:scale-105 transition">
                Lihat Lomba
            </a>

        </div>

    </div>

</body>
</html>