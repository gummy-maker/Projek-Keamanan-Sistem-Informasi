<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIAKAD - Politeknik Negeri Indramayu</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }

        h1, h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .material-symbols-outlined {
            font-size: 20px;
            vertical-align: middle;
        }

        /* Background gradient radial (tengah terang, pinggir biru tua) */
        .illus-bg {
            background: radial-gradient(
                circle at 50% 38%,
                #9bd6f7 0%,
                #3b8fdc 30%,
                #0f58b8 65%,
                #0b3a8c 100%
            );
        }

        /* Gradient gelap di bawah supaya teks terbaca */
        .illustration-overlay {
            background: linear-gradient(to top, rgba(8, 28, 80, 0.92), transparent);
        }
    </style>
</head>

<body class="min-h-screen bg-blue-950">

<main class="min-h-screen flex items-center justify-center p-4 sm:p-8 login-background">

    <div class="w-full max-w-5xl overflow-hidden rounded-2xl
                border border-blue-200/30 shadow-2xl
                grid grid-cols-1 lg:grid-cols-2">

        <!-- BAGIAN KIRI: ILUSTRASI -->
        <section class="hidden lg:flex relative illustration-section
                        flex-col justify-between overflow-hidden">

            <!-- 1. Background gradient -->
            <div class="absolute inset-0 illus-bg"></div>

            <!-- 2. Lingkaran besar di belakang karakter -->
            <div class="absolute -bottom-16 -left-10 w-[85%] aspect-square
                        rounded-full bg-sky-200/40"></div>

            <!-- 3. Ring dekoratif -->
            <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full border-[6px] border-sky-300/70"></div>
            <div class="absolute top-24 right-16 w-3 h-3 rounded-full border-2 border-sky-200/80"></div>
            <div class="absolute top-28 left-6 w-5 h-5 rounded-full border-2 border-sky-300/80"></div>
            <div class="absolute top-1/3 -left-6 w-16 h-16 rounded-full border-[5px] border-sky-300/60"></div>
            <div class="absolute top-[40%] -right-8 w-24 h-24 rounded-full border-[5px] border-sky-300/60"></div>
            <div class="absolute bottom-24 right-10 w-5 h-5 rounded-full border-2 border-sky-200/80"></div>
            <div class="absolute bottom-10 right-28 w-10 h-10 rounded-full border-[3px] border-sky-300/60"></div>

            <!-- 4. Karakter (di atas dekorasi) -->
            <img
                src="{{ asset('images/polindra-student.png') }}"
                alt="Ilustrasi mahasiswi Politeknik Negeri Indramayu"
                class="absolute inset-0 z-10 w-full h-full object-cover object-top"
            >

            <!-- Informasi Kampus (paling atas) -->
            <div class="absolute inset-x-0 bottom-0 z-20 p-6 pt-16 illustration-overlay">

                <span class="inline-flex items-center gap-2
                             rounded-full bg-teal-100 px-3 py-1
                             text-xs font-semibold text-teal-900 mb-2">

                    <span class="material-symbols-outlined">
                        verified_user
                    </span>

                    Portal Akademik Terpadu
                </span>

                <h2 class="text-white text-lg font-bold">
                    Politeknik Negeri Indramayu
                </h2>

                <p class="text-blue-100 text-xs mt-1">
                    SIAKAD • Ujian CBT • E-Learning
                </p>
            </div>
        </section>


        <!-- BAGIAN KANAN: FORM LOGIN -->
        <section class="flex items-center justify-center
                        bg-blue-100/30 p-5 sm:p-10">

            <div class="w-full max-w-md rounded-2xl bg-white
                        border border-slate-200 p-6 sm:p-8 shadow-xl">

                <!-- LOGO DAN JUDUL -->
                <header class="flex flex-col items-center text-center gap-3 mb-7">

                    <!-- Logo Polindra -->
                    <img
                        src="{{ asset('images/logo-polindra.png') }}"
                        alt="Logo Politeknik Negeri Indramayu"
                        class="w-16 h-16 object-contain"
                    >

                    <div>
                        <h1 class="text-xl font-bold text-slate-900">
                            Selamat Datang
                        </h1>

                        <p class="text-xs text-slate-500 mt-1">
                            Masuk ke SIAKAD Polindra untuk melanjutkan
                            aktivitas akademik Anda
                        </p>
                    </div>
                </header>


                <!-- FORM LOGIN -->
                <form onsubmit="return false;" class="space-y-4">

                    <!-- USERNAME / EMAIL / NIM / NIP -->
                    <div class="relative">

                        <span class="material-symbols-outlined
                                     absolute left-4 top-1/2
                                     -translate-y-1/2 text-slate-500">
                            mail
                        </span>

                        <input
                            type="text"
                            name="identifier"
                            placeholder="Email Kampus atau NIM / NIP"
                            autocomplete="username"
                            class="w-full rounded-full border border-slate-300
                                   bg-slate-50 py-3 pl-11 pr-4 text-sm
                                   outline-none focus:border-blue-900
                                   focus:ring-2 focus:ring-blue-100"
                        >
                    </div>


                    <!-- PASSWORD -->
                    <div class="relative">

                        <span class="material-symbols-outlined
                                     absolute left-4 top-1/2
                                     -translate-y-1/2 text-slate-500">
                            lock
                        </span>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Kata Sandi"
                            autocomplete="current-password"
                            class="w-full rounded-full border border-slate-300
                                   bg-slate-50 py-3 pl-11 pr-12 text-sm
                                   outline-none focus:border-blue-900
                                   focus:ring-2 focus:ring-blue-100"
                        >

                        <!-- Tombol Tampilkan Password -->
                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute right-4 top-1/2
                                   -translate-y-1/2 text-slate-500"
                            aria-label="Tampilkan kata sandi"
                        >
                            <span id="eyeIcon"
                                  class="material-symbols-outlined">
                                visibility
                            </span>
                        </button>
                    </div>


                    <!-- INGAT SAYA DAN LUPA PASSWORD -->
                    <div class="flex items-center justify-between text-xs">

                        <label class="flex items-center gap-2 text-slate-600">

                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-slate-300 text-blue-900"
                            >

                            Ingat saya
                        </label>

                        <a href="#"
                           class="text-blue-800 hover:underline">
                            Lupa kata sandi?
                        </a>
                    </div>


                    <!-- TOMBOL MASUK -->
                    <button
                        type="submit"
                        class="w-full flex items-center justify-center
                               gap-2 rounded-full bg-blue-950
                               px-6 py-3 text-sm font-semibold
                               text-white hover:bg-blue-800
                               transition"
                    >
                        Masuk ke SIAKAD

                        <span class="material-symbols-outlined">
                            arrow_forward
                        </span>
                    </button>

                </form>


                <!-- PEMISAH -->
                <div class="flex items-center gap-3 my-5">

                    <div class="h-px flex-1 bg-slate-200"></div>

                    <span class="text-xs text-slate-500">
                        Atau masuk dengan
                    </span>

                    <div class="h-px flex-1 bg-slate-200"></div>
                </div>


                <!-- GOOGLE LOGIN -->
                <button
                    type="button"
                    class="w-full flex items-center justify-center
                           gap-2 rounded-full border border-slate-300
                           bg-slate-50 px-4 py-3 text-xs
                           font-semibold text-slate-700
                           hover:bg-slate-100 transition"
                >

                    <span class="material-symbols-outlined text-blue-800">
                        account_circle
                    </span>

                    Akun Google Kampus (@polindra.ac.id)

                </button>


                <!-- FOOTER -->
                <p class="mt-6 text-center text-xs text-slate-500">

                    Kendala akses akun?

                    <a href="#"
                       class="font-semibold text-blue-800 hover:underline">
                        Hubungi UPA TIK Polindra
                    </a>

                </p>

            </div>
        </section>

    </div>
</main>


<!-- SCRIPT TAMPILKAN / SEMBUNYIKAN PASSWORD -->
<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {

        if (password.type === 'password') {

            password.type = 'text';
            eyeIcon.textContent = 'visibility_off';

        } else {

            password.type = 'password';
            eyeIcon.textContent = 'visibility';

        }

    });
</script>

</body>
</html>