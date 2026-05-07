<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Karya</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-blue-200 overflow-x-hidden font-sans">

<!-- GLOW BACKGROUND -->
<div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute w-[500px] h-[500px] bg-purple-300 rounded-full blur-3xl opacity-30 animate-pulse top-[-100px] left-[-100px]"></div>
    <div class="absolute w-[400px] h-[400px] bg-blue-300 rounded-full blur-3xl opacity-30 animate-pulse bottom-[-100px] right-[-100px]"></div>
</div>

<div class="min-h-screen flex items-center justify-center px-6">

<div class="w-full max-w-3xl bg-white/40 backdrop-blur-2xl rounded-3xl shadow-xl p-10 animate-fade-in">

    <!-- TITLE -->
    <h1 class="text-2xl font-bold text-center mb-6">
        Upload Karya 🪁
    </h1>

    <!-- STATUS CHECK -->
    @if(auth()->user()->status !== 'accepted')

        <!-- BELUM ACC -->
        <div class="text-center">
            <div class="text-5xl mb-3">⏳</div>

            <p class="text-lg font-semibold">
                Akun belum disetujui
            </p>

            <p class="text-gray-600 text-sm mb-5">
                Tunggu admin menyetujui akun kamu dulu ya
            </p>

            <a href="/dashboard-user"
            class="px-5 py-2 bg-black text-white rounded-full text-sm">
                Kembali
            </a>
        </div>

    @elseif($competition->status !== 'open')

        <!-- LOMBA TUTUP -->
        <div class="text-center">
            <div class="text-5xl mb-3">🚫</div>

            <p class="text-lg font-semibold">
                Lomba tidak tersedia
            </p>

            <p class="text-gray-600 text-sm mb-5">
                Lomba ini sudah ditutup atau selesai
            </p>
        </div>

    @elseif($isFull)
    

        <!-- FULL -->
        <div class="text-center">
            <div class="text-5xl mb-3">🔥</div>

            <p class="text-lg font-semibold">
                Kuota penuh
            </p>

            <p class="text-gray-600 text-sm mb-5">
                Peserta sudah mencapai batas maksimal
            </p>
        </div>

    @else

    <!-- FORM -->
    <form action="/submission" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <input type="hidden" name="competition_id" value="{{ $competition->id }}">

        <!-- TITLE -->
        <input type="text" name="title" placeholder="Judul Karya"
        class="w-full p-3 rounded-xl bg-white/60 outline-none focus:ring-2 focus:ring-purple-400">

        <!-- IMAGE UPLOAD -->
        <div class="space-y-2">

            <input type="file" name="photo" accept="image/*"
            onchange="previewImage(event)"
            class="w-full p-3 rounded-xl bg-white/60">

            <!-- PREVIEW -->
            <img id="preview"
            class="hidden w-full h-56 object-cover rounded-xl border">

        </div>

        <!-- HIDDEN DESC -->
        <input type="hidden" name="description" value="Karya peserta">

        <!-- BUTTON -->
        <button type="submit"
class="w-full bg-black text-white py-3 rounded-xl
hover:scale-105 hover:shadow-[0_10px_30px_rgba(0,0,0,0.3)]
active:scale-95 transition duration-300">
    🚀 Upload Sekarang
</button>

    </form>

    @endif

</div>

</div>

<!-- SCRIPT -->
<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.classList.remove('hidden');
}
</script>

</body>
</html>