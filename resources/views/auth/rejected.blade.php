<!DOCTYPE html>
<html>
<head>
    <title>Akun Ditolak</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>

<body class="font-[Outfit]">

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10">
    <img src="{{ asset('assets/bg.jpg') }}" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-red-500/20 backdrop-blur-md"></div>
</div>

<div class="min-h-screen flex items-center justify-center px-6">

    <div class="w-full max-w-md 
                bg-white/30 backdrop-blur-2xl 
                rounded-3xl 
                shadow-[0_20px_60px_rgba(0,0,0,0.2)] 
                px-10 py-12 text-center">

        <!-- ICON -->
        <div class="text-6xl mb-4">❌</div>

        <!-- TITLE -->
        <h1 class="text-2xl font-bold mb-2 text-red-600">
            Akun Ditolak
        </h1>

        <!-- DESC -->
        <p class="text-gray-700 mb-6">
            Maaf, akun kamu tidak disetujui oleh admin.  
            Kamu tidak dapat mengakses sistem lomba atau mengunggah karya.
            <br><br>
            Jika ini adalah kesalahan, silakan hubungi admin untuk verifikasi ulang.
        </p>

        <!-- OPTIONAL REASON (kalau mau nanti dari DB) -->
        @if(isset($reason))
        <div class="bg-white/40 rounded-2xl p-4 mb-6 text-sm text-gray-700">
            <b>Alasan:</b> {{ $reason }}
        </div>
        @endif

        <!-- ACTION -->
        <div class="flex flex-col gap-3">

            <a href="/" 
               class="px-6 py-2 rounded-full bg-black text-white text-sm hover:scale-105 transition">
                Kembali ke Beranda
            </a>
<!---
            <a href="mailto:firliastuti114@gmail.com"
               class="px-6 py-2 rounded-full bg-red-500 text-white text-sm hover:scale-105 transition">
                Hubungi Admin
            </a>
---->
        </div>

    </div>

</div>

</body>
</html>