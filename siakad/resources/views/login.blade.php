
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login SIAKAD - Politeknik Negeri Indramayu</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Konfigurasi Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1B365D',
                        secondary: '#2C609A',
                        tertiary: '#006A61',
                        background: '#F8F9FF',
                        surface: '#F8F9FF',
                        'surface-container-low': '#EFF4FF',
                        'surface-container-lowest': '#FFFFFF',
                        'on-surface': '#0B1C30',
                        'on-surface-variant': '#44474E',
                        'outline-variant': '#C4C6CF',
                    },
                    fontFamily: {
    display: ['Inter', 'sans-serif'],
    headline: ['Inter', 'sans-serif'],
    body: ['Inter', 'sans-serif'],
                    },
                    fontSize: {
                        'headline-md': ['20px', { lineHeight: '28px' }],
                        'title-md': ['16px', { lineHeight: '24px' }],
                        'body-md': ['14px', { lineHeight: '20px' }],
                        'label-sm': ['12px', { lineHeight: '16px' }],
                        'label-lg': ['14px', { lineHeight: '20px' }],
                    }
                }
            }
        };
    </script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <style>
    html { font-size: 80%; }

    body { font-family: 'Inter', sans-serif; }

    h1, h2 { font-family: 'Inter', sans-serif; }

    html .text-xs { font-size: 11px; line-height: 16px; }

    .material-symbols-outlined {
        display: inline-block;
        width: 1em;
        height: 1em;
        line-height: 1 !important;
        overflow: hidden;
        white-space: nowrap;
        vertical-align: middle;
    }

    :root {
        --aurora-navy: #0E131F;
        --aurora-royal: #163A9E;
        --aurora-bright: #1D63B8;
        --aurora-teal: #22A6A1;
        --aurora-mint: #7FDDA0;
        --aurora-lime: #DCEB7A;
    }

    .aurora-outer-overlay {
        background: linear-gradient(135deg, rgba(14, 19, 31, 0.78) 0%, rgba(22, 58, 158, 0.72) 100%);
    }

    .aurora-showcase-frame {
        background: linear-gradient(145deg, rgba(14, 19, 31, 0.88) 0%, rgba(22, 58, 158, 0.78) 55%, rgba(29, 99, 184, 0.72) 100%);
        border-color: rgba(127, 221, 160, 0.24);
    }

    .aurora-left-panel {
        background: linear-gradient(135deg, var(--aurora-royal) 0%, var(--aurora-bright) 100%);
    }

    .aurora-fluid-layer {
        background:
            radial-gradient(circle at 95% 6%, rgba(220, 235, 122, 0.28) 0%, transparent 28%),
            radial-gradient(circle at 82% 18%, rgba(127, 221, 160, 0.42) 0%, transparent 45%),
            radial-gradient(circle at 30% 48%, rgba(34, 166, 161, 0.55) 0%, transparent 50%),
            radial-gradient(circle at 36% 42%, rgba(127, 221, 160, 0.28) 0%, transparent 40%),
            radial-gradient(circle at 75% 75%, rgba(34, 166, 161, 0.28) 0%, transparent 48%);
    }

    .aurora-halftone-layer {
        background-image: radial-gradient(rgba(127, 221, 160, 0.16) 1px, transparent 1px);
        background-size: 14px 14px;
    }

    .aurora-bottom-scrim {
        height: 25%;
        background: linear-gradient(to top, rgba(14, 19, 31, 0.88) 0%, rgba(14, 19, 31, 0.55) 60%, transparent 100%);
    }

    .aurora-badge {
        background-color: var(--aurora-mint);
        color: var(--aurora-navy);
    }

    .aurora-lime-dot { background-color: var(--aurora-lime); }

    .aurora-input:focus {
        border-color: var(--aurora-royal);
        box-shadow: 0 0 0 3px rgba(29, 99, 184, 0.2);
    }

    .aurora-icon { color: var(--aurora-bright); }

    .aurora-link { color: var(--aurora-royal); }

    .aurora-link:hover { color: var(--aurora-bright); }

    .aurora-cta-btn {
        background: linear-gradient(135deg, var(--aurora-royal) 0%, var(--aurora-bright) 100%);
        color: #FFFFFF;
    }

    .illustration-section {
        min-height: min(500px, calc(100dvh - 48px));
    }
    /* Font di kolom isian tetap sama saat diklik */
.aurora-input,
.aurora-input:focus,
.aurora-input:-webkit-autofill,
.aurora-input::first-line,
.aurora-input:-webkit-autofill::first-line {
    font-family: 'Inter', sans-serif !important;
    font-size: 0.875rem !important;
    font-weight: 400 !important;
}
</style>
</head>

<body class="bg-primary text-slate-900 font-body antialiased">

    <!-- Pola Batik Lereng -->
    <svg class="absolute w-0 h-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <defs>
            <pattern
                id="batik-lereng"
                width="96"
                height="96"
                patternUnits="userSpaceOnUse"
                patternTransform="rotate(45)"
            >
                <path d="M 0 0 Q 3 -3 6 0 T 12 0 T 18 0 T 24 0 T 30 0 T 36 0 T 42 0 T 48 0 T 54 0 T 60 0 T 66 0 T 72 0 T 78 0 T 84 0 T 90 0 T 96 0"
                    fill="none" stroke="#7FDDA0" stroke-width="1.8"/>

                <path d="M 0 48 Q 3 45 6 48 T 12 48 T 18 48 T 24 48 T 30 48 T 36 48 T 42 48 T 48 48 T 54 48 T 60 48 T 66 48 T 72 48 T 78 48 T 84 48 T 90 48 T 96 48"
                    fill="none" stroke="#7FDDA0" stroke-width="1.8"/>

                <path d="M 0 96 Q 3 93 6 96 T 12 96 T 18 96 T 24 96 T 30 96 T 36 96 T 42 96 T 48 96 T 54 96 T 60 96 T 66 96 T 72 96 T 78 96 T 84 96 T 90 96 T 96 96"
                    fill="none" stroke="#7FDDA0" stroke-width="1.8"/>

                <path d="M 14 14 Q 9 24 14 34" fill="none" stroke="#FFFFFF" stroke-width="1.4"/>
                <path d="M 24 38 Q 20 24 24 11" fill="none" stroke="#22A6A1" stroke-width="1.6"/>
                <path d="M 20 16 L 24 9.5 L 28 16" fill="none" stroke="#22A6A1" stroke-width="1.6"/>
                <path d="M 34 14 Q 39 24 34 34" fill="none" stroke="#FFFFFF" stroke-width="1.4"/>

                <path d="M 62 14 Q 57 24 62 34" fill="none" stroke="#22A6A1" stroke-width="1.4"/>
                <path d="M 72 10 Q 76 24 72 37" fill="none" stroke="#FFFFFF" stroke-width="1.6"/>
                <path d="M 68 32 L 72 38.5 L 76 32" fill="none" stroke="#FFFFFF" stroke-width="1.6"/>
                <path d="M 82 14 Q 87 24 82 34" fill="none" stroke="#22A6A1" stroke-width="1.4"/>

                <path d="M 14 62 Q 9 72 14 82" fill="none" stroke="#22A6A1" stroke-width="1.4"/>
                <path d="M 24 58 Q 28 72 24 85" fill="none" stroke="#FFFFFF" stroke-width="1.6"/>
                <path d="M 20 80 L 24 86.5 L 28 80" fill="none" stroke="#FFFFFF" stroke-width="1.6"/>
                <path d="M 34 62 Q 39 72 34 82" fill="none" stroke="#22A6A1" stroke-width="1.4"/>

                <path d="M 62 62 Q 57 72 62 82" fill="none" stroke="#FFFFFF" stroke-width="1.4"/>
                <path d="M 72 86 Q 68 72 72 59" fill="none" stroke="#22A6A1" stroke-width="1.6"/>
                <path d="M 68 64 L 72 57.5 L 76 64" fill="none" stroke="#22A6A1" stroke-width="1.6"/>
                <path d="M 82 62 Q 87 72 82 82" fill="none" stroke="#FFFFFF" stroke-width="1.4"/>
            </pattern>
        </defs>
    </svg>

    <main class="relative min-h-screen w-full flex items-center justify-center p-4 sm:p-8 overflow-hidden">

        <!-- Background Foto Kampus -->
        <img
            src="{{ asset('images/kampus.jpg') }}"
            alt="Gedung Politeknik Negeri Indramayu"
            class="absolute inset-0 w-full h-full object-cover object-center"
        >

        <!-- Overlay Biru -->
        <div class="aurora-outer-overlay absolute inset-0" aria-hidden="true"></div>

        <!-- Ornamen Batik Background -->
        <svg class="absolute inset-0 w-full h-full opacity-[0.10] pointer-events-none" aria-hidden="true">
            <rect width="100%" height="100%" fill="url(#batik-lereng)"></rect>
        </svg>

        <!-- Container Utama -->
        <div class="aurora-showcase-frame relative z-10 w-full max-w-5xl rounded-xl border shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-stretch">

            <!-- BAGIAN KIRI -->
<section class="aurora-left-panel hidden lg:flex lg:col-span-6 relative flex-col justify-between overflow-hidden illustration-section">
                <div class="aurora-fluid-layer absolute inset-0 z-0 pointer-events-none"></div>

                <div class="aurora-halftone-layer absolute inset-0 z-10 pointer-events-none"></div>

                <!-- Batik -->
                <svg class="absolute inset-0 z-10 w-full h-full opacity-[0.15] pointer-events-none" aria-hidden="true">
                    <rect width="100%" height="100%" fill="url(#batik-lereng)"></rect>
                </svg>

                <!-- Ilustrasi Mahasiswa -->
                <img
                    src="{{ asset('images/polindra-student.png') }}"
                    alt="Ilustrasi mahasiswa Politeknik Negeri Indramayu"
                    class="absolute inset-0 z-20 w-full h-full object-contain object-top pointer-events-none"
                >

                <!-- Informasi Kampus -->
                <div class="aurora-bottom-scrim absolute inset-x-0 bottom-0 z-30 p-6 flex flex-col justify-end gap-1">

                    <span class="aurora-badge inline-flex items-center gap-1.5 self-start px-3 py-1 rounded-full font-body text-xs font-semibold">

                        <span class="aurora-lime-dot w-2 h-2 rounded-full"></span>

                        <span class="material-symbols-outlined text-base">
                            verified_user
                        </span>

                        Portal Akademik Terpadu
                    </span>

                    <p class="font-headline text-base font-semibold text-white">
                        Politeknik Negeri Indramayu
                    </p>

                    <p class="font-body text-xs text-blue-100">
                        SIAKAD • Ujian CBT • E-Learning
                    </p>

                </div>
            </section>

            <!-- BAGIAN KANAN -->
            <section class="lg:col-span-6 p-6 sm:p-10 flex items-center justify-center relative overflow-hidden">

                <!-- Ornamen Batik -->
                <svg class="absolute inset-0 z-0 w-full h-full opacity-[0.06] pointer-events-none" aria-hidden="true">
                    <rect width="100%" height="100%" fill="url(#batik-lereng)"></rect>
                </svg>

                <!-- Card Login -->
                <div class="relative z-10 w-full max-w-md bg-white border border-slate-200 rounded-xl p-8 shadow-xl flex flex-col gap-5 overflow-hidden">

                    <!-- Aksen Batik Atas -->
                    <svg class="pointer-events-none absolute inset-x-0 top-0 w-full h-2.5" preserveAspectRatio="none" viewBox="0 0 400 10" aria-hidden="true">
                        <path d="M 0 3 Q 10 0 20 3 T 40 3 T 60 3 T 80 3 T 100 3 T 120 3 T 140 3 T 160 3 T 180 3 T 200 3 T 220 3 T 240 3 T 260 3 T 280 3 T 300 3 T 320 3 T 340 3 T 360 3 T 380 3 T 400 3"
                            fill="none" stroke="#22A6A1" stroke-width="1.6"/>

                        <path d="M 0 6 Q 10 3 20 6 T 40 6 T 60 6 T 80 6 T 100 6 T 120 6 T 140 6 T 160 6 T 180 6 T 200 6 T 220 6 T 240 6 T 260 6 T 280 6 T 300 6 T 320 6 T 340 6 T 360 6 T 380 6 T 400 6"
                            fill="none" stroke="#7FDDA0" stroke-width="1.4"/>
                    </svg>

                    <!-- Logo dan Judul -->
                    <header class="flex flex-col items-center text-center gap-2.5">

                        <img
                            src="{{ asset('images/logo-polindra.png') }}"
                            alt="Logo Politeknik Negeri Indramayu"
                            class="w-16 h-16 object-contain"
                        >

                        <div class="flex flex-col gap-1">

                            <h1 class="font-headline text-xl font-bold text-slate-900">
                                SELAMAT DATANG DI PORTAL AKADEMIK POLINDRA
                            </h1>

                            <p class="font-body text-sm text-slate-500">
                                Masuk menggunakan akun resmi Anda
                            </p>

                        </div>
                    </header>

                    <!-- FORM LOGIN -->
                    <form action="{{ route('login.process') }}" method="POST">
    @csrf

                        <!-- NIM / NIP / EMAIL -->
                        <label class="flex flex-col gap-1.5">

                            <span class="sr-only">NIM atau Email</span>

                            <div class="relative flex items-center">

                                <span class="aurora-icon material-symbols-outlined text-lg absolute left-4 pointer-events-none">
                                    badge
                                </span>

                                <input
                                    id="identifier"
                                    type="text"
                                    name="identifier"
                                    autocomplete="username"
                                    placeholder="NIM / NIP atau Email (@polindra.ac.id)"
                                    class="aurora-input w-full rounded-full border border-slate-300 bg-slate-50 pl-11 pr-4 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                >

                            </div>
                        </label>

                        <!-- PASSWORD -->
                        <div class="flex flex-col gap-1.5">

                            <label for="password" class="sr-only">
                                Kata Sandi
                            </label>

                            <div class="relative flex items-center">

                                <span class="aurora-icon material-symbols-outlined text-lg absolute left-4 pointer-events-none">
                                    lock
                                </span>

                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    autocomplete="current-password"
                                    placeholder="Kata Sandi"
                                    class="aurora-input w-full rounded-full border border-slate-300 bg-slate-50 pl-11 pr-11 py-3 text-sm text-slate-900 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                >

                                <!-- Tombol Lihat Password -->
                                <button
                                    id="toggle-password"
                                    type="button"
                                    aria-label="Tampilkan kata sandi"
                                    class="aurora-icon absolute right-3 inline-flex items-center justify-center w-8 h-8 rounded-full hover:bg-slate-100"
                                >
                                    <span id="toggle-icon" class="material-symbols-outlined text-lg">
                                        visibility
                                    </span>
                                </button>

                            </div>
                        </div>

                        <!-- INGAT SAYA DAN LUPA PASSWORD -->
                        <div class="flex items-center justify-between gap-2 px-1">

                            <label class="inline-flex items-center gap-2 cursor-pointer">

                                <input
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-slate-300 text-blue-800 focus:ring-blue-200"
                                >

                                <span class="text-xs text-slate-600">
                                    Ingat saya
                                </span>

                            </label>

                            <a href="#" class="aurora-link text-xs font-medium hover:underline">
                                Lupa kata sandi?
                            </a>

                        </div>

                        <!-- TOMBOL MASUK -->
                        <button
                            type="submit"
                            class="aurora-cta-btn w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-sm font-semibold transition-all shadow-sm"
                        >

                            <span>Masuk ke SIAKAD</span>

                            <span class="material-symbols-outlined text-lg">
                                arrow_forward
                            </span>

                        </button>

                    </form>

                    <!-- FOOTER -->
                    <p class="text-xs text-center text-slate-500">

                        Kendala akses akun?

                        <a href="#" class="aurora-link font-semibold hover:underline">
                            Hubungi UPA TIK Polindra
                        </a>

                    </p>

                </div>
            </section>

        </div>
    </main>

    <!-- SCRIPT TAMPILKAN / SEMBUNYIKAN PASSWORD -->
    <script>
        (function () {

            const button = document.getElementById('toggle-password');
            const input = document.getElementById('password');
            const icon = document.getElementById('toggle-icon');

            if (button && input && icon) {

                button.addEventListener('click', function () {

                    const isPassword = input.type === 'password';

                    input.type = isPassword ? 'text' : 'password';

                    icon.textContent = isPassword
                        ? 'visibility_off'
                        : 'visibility';

                    button.setAttribute(
                        'aria-label',
                        isPassword
                            ? 'Sembunyikan kata sandi'
                            : 'Tampilkan kata sandi'
                    );

                });

            }

        })();
    </script>

</body>
</html>
