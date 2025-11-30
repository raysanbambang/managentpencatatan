<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Pencatatan SKPD</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-slate-950 flex items-center justify-center px-4">
    <!-- Background decoration -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 -right-40 h-80 w-80 rounded-full bg-gradient-to-br from-indigo-500/20 to-sky-500/20 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-80 w-80 rounded-full bg-gradient-to-tr from-emerald-500/20 to-cyan-500/20 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-96 w-96 rounded-full bg-gradient-to-r from-violet-500/10 to-fuchsia-500/10 blur-3xl"></div>
    </div>

    <!-- Login Card -->
    <main class="w-full max-w-md">
        <div class="rounded-2xl border border-white/10 bg-slate-900/80 shadow-[0_24px_80px_rgba(15,23,42,0.90)] backdrop-blur-xl p-8">
            <!-- Logo & Title -->
            <div class="text-center mb-8">
                <div class="mx-auto h-16 w-16 rounded-xl bg-gradient-to-tr from-indigo-500 via-sky-500 to-emerald-400 flex items-center justify-center p-1 shadow-lg shadow-sky-500/40 mb-4">
                    <div class="h-full w-full rounded-lg bg-slate-950/90 flex items-center justify-center">
                        <span class="text-base font-extrabold tracking-tight text-white">PA</span>
                    </div>
                </div>
                <h1 class="text-2xl font-semibold text-slate-50 mb-1">Selamat Datang</h1>
                <p class="text-sm text-slate-400">Masuk ke sistem Pencatatan SKPD</p>
            </div>

            <!-- Login Form -->
            <form class="space-y-5" action="{{ url('/sesi/login') }}" method="POST">
                @csrf
                @method('POST')
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ Session::get('email') }}" required
                           class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition"
                           placeholder="Masukkan Email">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-slate-300 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="w-full rounded-lg border border-white/10 bg-slate-800/50 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-1 focus:ring-indigo-400/30 transition"
                           placeholder="Masukkan Password">
                </div>
                <div class="space-y-3">
                    <button type="submit"
                            class="w-full rounded-xl bg-indigo-500 px-4 py-2 text-sm font-medium text-white shadow-lg shadow-indigo-500/40 hover:bg-indigo-400 hover:shadow-indigo-400/50 transition-all duration-150">
                        Login
                    </button>
                    <a href="{{ route('tables') }}"
                       class="block w-full rounded-xl border border-white/15 bg-slate-800/50 px-4 py-2 text-sm font-medium text-slate-300 hover:bg-white/5 transition-all duration-150 text-center">
                        Masuk tanpa login
                    </a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>