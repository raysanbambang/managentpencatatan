<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ujikom Pencatatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 font-[Inter] antialiased">
    <!-- Background decoration -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 -right-40 h-80 w-80 rounded-full bg-gradient-to-br from-indigo-500/20 to-sky-500/20 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-80 w-80 rounded-full bg-gradient-to-tr from-emerald-500/20 to-cyan-500/20 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-96 w-96 rounded-full bg-gradient-to-r from-violet-500/10 to-fuchsia-500/10 blur-3xl"></div>
    </div>

    <!-- Main Content -->
    <main class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-2xl w-full text-center space-y-8">
            <!-- Logo -->
            <div class="mx-auto">
                <div class="inline-flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-tr from-indigo-500 via-sky-500 to-emerald-400 shadow-xl shadow-sky-500/40 p-1">
                    <div class="h-full w-full rounded-xl bg-slate-950/90 flex items-center justify-center">
                        <span class="text-lg font-extrabold tracking-tight text-white">PA</span>
                    </div>
                </div>
            </div>

            <!-- Title & Description -->
            <div class="space-y-4">
                <h1 class="text-3xl sm:text-4xl font-semibold text-slate-50">
                    Sistem Pencatatan SKPD Modern
                </h1>
                <p class="text-sm sm:text-base text-slate-400 max-w-xl mx-auto">
                    Dashboard internal untuk memantau status pengumpulan dokumen, metadata, dan publikasi SKPD
                    dengan tampilan modern dan responsif.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ url('/sesi') }}"
                   class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-indigo-500 px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-indigo-500/40 hover:bg-indigo-400 hover:shadow-indigo-400/50 transition-all duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h7.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                    </svg>
                    Masuk ke Dashboard
                </a>
                <a href="{{ route('tables') }}"
                   class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-white/10 bg-slate-900/50 px-5 py-2.5 text-sm font-medium text-slate-200 hover:bg-slate-800/80 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h4.5v4.5h-4.5V4.5zM3.75 15h4.5v4.5h-4.5V15zM15 4.5h4.5v4.5H15V4.5zM15 15h4.5v4.5H15V15z" />
                    </svg>
                    Lihat Data tanpa Login
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="fixed bottom-0 left-0 right-0 border-t border-white/5 bg-slate-950/90 backdrop-blur-xl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-3">
            <p class="text-center text-[11px] text-slate-500">
                CREATE BY REYSAN BAMBANG
            </p>
        </div>
    </footer>
</body>
</html>