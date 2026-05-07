<!DOCTYPE html>
<html>
<head>
    <title>Menunggu Verifikasi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>

<body class="font-[Outfit]">

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10">
    <img src="{{ asset('assets/bg.jpg') }}" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-white/40 backdrop-blur-md"></div>
</div>

<div class="min-h-screen flex items-center justify-center px-6">

    <div class="w-full max-w-md 
                bg-white/30 backdrop-blur-2xl 
                rounded-3xl 
                shadow-[0_20px_60px_rgba(0,0,0,0.2)] 
                px-10 py-12 text-center">

        <!-- ICON -->
        <div class="text-6xl mb-4">⏳</div>

        <!-- TITLE -->
        <h1 class="text-2xl font-bold mb-2">
            Menunggu Persetujuan
        </h1>

        <!-- DESC -->
        <p class="text-gray-700 mb-6">
            Akun kamu sedang diverifikasi oleh admin.  
            Tunggu sebentar ya sebelum bisa ikut lomba dan upload karya.
        </p>

        <!-- ACTION -->
        <div class="flex flex-col gap-3">

            <a href="/" 
            class="px-6 py-2 rounded-full bg-black text-white text-sm hover:scale-105 transition">
                Kembali
            </a>


        </div>

    </div>

</div>

</body>
</html>