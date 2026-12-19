<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin | SIAKAD</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
<aside class="w-60 shrink-0 min-h-screen bg-[#1E40AF] text-white flex flex-col">

    <!-- Logo dan Identitas -->
    <div class="px-4 py-5 border-b border-white/15 flex items-center gap-3">
        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
            <span class="text-blue-800 font-bold text-lg">S</span>
        </div>

        <div>
            <h1 class="text-lg font-bold">SIAKAD</h1>
            <p class="text-xs text-blue-100">
                Sistem Informasi Akademik
            </p>
        </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="p-4 flex-1">
        <p class="text-xs uppercase tracking-wider text-blue-200 mb-3">
            Menu Utama
        </p>

        <a href="#"
           class="flex items-center gap-3 px-4 py-3 rounded-lg bg-[#2952CC] text-white font-medium">
            <span>▦</span>
            <span>Dashboard</span>
        </a>
    </nav>

    <!-- Informasi Versi -->
    <div class="p-4 border-t border-white/15">
        <p class="text-xs text-blue-200">
            Portal Akademik
        </p>
        <p class="text-xs text-blue-100 mt-1">
            Super Admin
        </p>
    </div>

</aside>

        <!-- Main Content -->
        <main class="flex-1">

            <!-- Navbar -->
            <!-- Navbar -->
<header class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center">

    <div>
        <h2 class="text-xl font-bold text-slate-800">
            Dashboard Super Admin
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Sistem Informasi Akademik
        </p>
    </div>

    <div class="flex items-center gap-3">

        <div class="text-right">
            <p class="font-semibold text-slate-800 text-sm">
                Super Admin
            </p>

            <p class="text-xs text-slate-500">
                Administrator Sistem
            </p>
        </div>

        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-bold">
            SA
        </div>

    </div>

</header>

            <!-- Dashboard Content -->
            <section class="p-8">
                <h3 class="text-lg font-semibold text-slate-800">
                    Selamat Datang, Super Admin
                </h3>

                <p class="text-slate-500 mt-2">
                    Berikut adalah ringkasan sistem akademik.
                </p>

            </section>

        </main>

    </div>

</body>
</html>
