<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Sistem Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 flex min-h-screen">

    <div class="hidden lg:flex lg:w-1/2 bg-slate-900 p-12 flex-col justify-between relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/50 to-transparent z-0"></div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center text-xl shadow-lg">🏛️</div>
            <span class="text-white font-bold tracking-widest uppercase text-sm">UTB Academic System</span>
        </div>

        <div class="relative z-10">
            <h1 class="text-5xl font-black text-white mb-6 leading-tight">
                Pusat Kendali <br> <span class="text-indigo-400">Data Akademik.</span>
            </h1>
            <p class="text-slate-400 text-lg max-w-md leading-relaxed">
                Akses eksklusif untuk staf tata usaha dan administrator dalam mengelola data jurusan, mahasiswa, dan kurikulum perkuliahan.
            </p>
        </div>

        <div class="relative z-10 border-t border-slate-700/50 pt-6">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Dikembangkan Oleh</p>
            <p class="text-slate-300 font-bold mt-1">Muhammad Sidik Rehan Pratama — Teknik Informatika</p>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12">
        <div class="w-full max-w-md bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100">
            <div class="mb-10 text-center lg:text-left">
                <h2 class="text-3xl font-black text-slate-900 mb-2">Login Admin</h2>
                <p class="text-slate-500 font-medium">Silakan masukkan kredensial Anda.</p>
            </div>

            @if (session('status'))
                <div class="mb-4 font-bold text-sm text-emerald-600 bg-emerald-50 p-4 rounded-xl">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
                    <input id="email" class="block w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 focus:bg-white transition-all outline-none" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@utb.ac.id">
                    @error('email')
                        <p class="mt-2 text-sm text-rose-600 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-bold text-slate-700">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors" href="{{ route('password.request') }}">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>
                    <input id="password" class="block w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 focus:bg-white transition-all outline-none" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                    @error('password')
                        <p class="mt-2 text-sm text-rose-600 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" class="w-5 h-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 bg-slate-50 cursor-pointer" name="remember">
                    <label for="remember_me" class="ml-3 text-sm font-bold text-slate-600 cursor-pointer">
                        Ingat sesi saya
                    </label>
                </div>

                <button type="submit" class="w-full py-4 bg-slate-900 text-white font-bold rounded-xl hover:bg-indigo-600 hover:shadow-lg hover:shadow-indigo-200 transition-all duration-300">
                    Masuk ke Panel
                </button>
            </form>

            @if (Route::has('register'))
                <p class="mt-8 text-center text-sm font-bold text-slate-500">
                    Belum punya akses admin? 
                    <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 transition-colors">Daftar sekarang</a>
                </p>
            @endif
        </div>
    </div>
</body>
</html>