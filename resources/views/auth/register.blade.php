<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">

<style>
    * { -webkit-tap-highlight-color: transparent; }
    body { font-family: 'Outfit', sans-serif; }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .toast-slide { animation: slideDown 0.35s ease forwards; }
    .card-fadein { animation: fadeUp 0.5s ease forwards; }

    /* Hilangkan styling bawaan browser pada input */
    input:-webkit-autofill {
        -webkit-box-shadow: 0 0 0px 1000px rgba(255,255,255,0.6) inset;
    }

    .form-input {
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-input:focus {
        outline: none;
        border-color: rgba(0,0,0,0.25);
        box-shadow: 0 0 0 3px rgba(0,0,0,0.06);
    }

    .btn-daftar {
        transition: transform 0.15s, opacity 0.15s;
    }
    .btn-daftar:active {
        transform: scale(0.97);
        opacity: 0.85;
    }

    .back-btn {
        transition: background 0.2s, transform 0.2s;
    }
    .back-btn:active {
        transform: scale(0.96);
        background: rgba(255,255,255,0.45);
    }

    /* Toast slide out */
    .toast-out {
        transition: opacity 0.3s ease, transform 0.3s ease;
        opacity: 0 !important;
        transform: translateY(-20px) !important;
    }
</style>

</head>

<body class="min-h-screen flex flex-col">

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10">
    <img src="{{ asset('assets/bg.jpg') }}" alt="" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
</div>

<!-- TOAST ERROR — di atas, full width mobile friendly -->
@if ($errors->any())
<div id="toastError"
class="toast-slide fixed top-0 left-0 right-0 z-50 mx-4 mt-4
bg-white/50 backdrop-blur-xl
border border-white/60
shadow-[0_8px_30px_rgba(0,0,0,0.15)]
px-5 py-4 rounded-2xl
flex items-start gap-3">

    <div class="text-xl mt-0.5">⚠️</div>

    <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold text-gray-800">
            Gagal Register
        </p>
        <p class="text-xs text-gray-600 mt-0.5 leading-relaxed">
            {{ $errors->first() }}
        </p>
    </div>

    <!-- Tombol tutup manual -->
    <button onclick="dismissToast()"
    class="text-gray-400 text-lg leading-none mt-0.5 flex-shrink-0">
        ✕
    </button>

</div>
@endif

<!-- MAIN CONTENT -->
<div class="flex-1 flex flex-col px-5 pt-6 pb-10">

    <!-- BACK BUTTON -->
    <div class="mb-6">
        <a href="/"
        class="back-btn inline-flex items-center gap-2 px-5 py-2.5
        bg-white/25 backdrop-blur-xl
        border border-white/50
        rounded-full text-sm font-medium text-gray-800
        shadow-md">
            <span>←</span>
            Kembali
        </a>
    </div>

    <!-- CARD -->
    <div class="card-fadein w-full max-w-md mx-auto
    bg-white/35 backdrop-blur-xl
    rounded-3xl px-6 py-10
    shadow-[0_16px_48px_rgba(0,0,0,0.15)]
    border border-white/60">

        <h2 class="text-2xl font-bold mb-7 text-center text-gray-900">
            Register
        </h2>

        <form method="POST" action="/register" class="space-y-3" novalidate>
            @csrf

            <!-- NAMA -->
            <div>
                <input
                    type="text"
                    name="name"
                    placeholder="Nama"
                    value="{{ old('name') }}"
                    class="form-input w-full px-4 py-3.5 rounded-2xl
                    bg-white/55 border border-white/70
                    text-gray-900 text-sm placeholder-gray-400"
                >
                @error('name')
                <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- KELAS -->
            <div>
                <input
                    type="text"
                    name="kelas"
                    placeholder="Kelas"
                    value="{{ old('kelas') }}"
                    class="form-input w-full px-4 py-3.5 rounded-2xl
                    bg-white/55 border border-white/70
                    text-gray-900 text-sm placeholder-gray-400"
                >
                @error('kelas')
                <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- EMAIL -->
            <div>
                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    inputmode="email"
                    class="form-input w-full px-4 py-3.5 rounded-2xl
                    bg-white/55 border border-white/70
                    text-gray-900 text-sm placeholder-gray-400
                    @error('email') border-red-400 bg-red-50/40 @enderror"
                >
                @error('email')
                <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div class="relative">
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Password"
                    autocomplete="new-password"
                    class="form-input w-full px-4 py-3.5 rounded-2xl
                    bg-white/55 border border-white/70
                    text-gray-900 text-sm placeholder-gray-400 pr-12
                    @error('password') border-red-400 bg-red-50/40 @enderror"
                >
                <!-- Toggle show/hide password -->
                <button type="button"
                onclick="togglePass('password', this)"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs select-none">
                    Lihat
                </button>
                @error('password')
                <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- KONFIRMASI PASSWORD -->
            <div class="relative">
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    placeholder="Konfirmasi Password"
                    autocomplete="new-password"
                    class="form-input w-full px-4 py-3.5 rounded-2xl
                    bg-white/55 border border-white/70
                    text-gray-900 text-sm placeholder-gray-400 pr-12
                    @error('password_confirmation') border-red-400 bg-red-50/40 @enderror"
                >
                <button type="button"
                onclick="togglePass('password_confirmation', this)"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs select-none">
                    Lihat
                </button>
                @error('password_confirmation')
                <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- SUBMIT -->
            <button
                type="submit"
                class="btn-daftar w-full py-3.5 mt-2 rounded-2xl
                bg-gray-900 text-white text-sm font-semibold
                shadow-md">
                Daftar
            </button>

        </form>

        <!-- LOGIN LINK -->
        <p class="text-center mt-5 text-sm text-gray-600">
            Sudah punya akun?
            <a href="/login" class="text-gray-900 font-semibold underline underline-offset-2">
                Login
            </a>
        </p>

    </div>

</div>

<script>
    // Auto-dismiss toast setelah 4 detik
    function dismissToast() {
        const toast = document.getElementById('toastError');
        if (!toast) return;
        toast.classList.add('toast-out');
        setTimeout(() => toast.remove(), 350);
    }
    setTimeout(dismissToast, 4000);

    // Toggle show/hide password
    function togglePass(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = 'Sembunyikan';
        } else {
            input.type = 'password';
            btn.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>