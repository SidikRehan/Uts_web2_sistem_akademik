<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Administrator - Sistem Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 flex min-h-screen">

    <div class="hidden lg:flex lg:w-1/2 bg-indigo-900 p-12 flex-col justify-between relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-slate-900/80 to-transparent z-0"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[40rem] h-[40rem] bg-indigo-500/20 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-lg">🛡️</div>
            <span class="text-white font-bold tracking-widest uppercase text-sm">Registrasi Keamanan</span>
        </div>

        <div class="relative z-10">
            <h1 class="text-5xl font-black text-white mb-6 leading-tight">
                Buat Kredensial <br> <span class="text-indigo-300">Administrator.</span>
            </h1>
            <p class="text-indigo-100 text-lg max-w-md leading-relaxed">
                Silakan daftarkan identitas Anda untuk mendapatkan hak akses ke dalam pusat kendali data akademik Universitas.
            </p>
        </div>

        <div class="relative z-10 border-t border-indigo-700/50 pt-6">
            <p class="text-indigo-300 text-xs font-bold uppercase tracking-widest">Sistem Requirement by</p>
            <p class="text-white font-bold mt-1">UTS_Muhammad Sidik Rehan Pratama_23552011440
            </p>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 overflow-y-auto h-screen">
        <div class="w-full max-w-md bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 my-auto">
            <div class="mb-8 text-center lg:text-left">
                <h2 class="text-3xl font-black text-slate-900 mb-2">Daftar Admin Baru</h2>
                <p class="text-slate-500 font-medium">Lengkapi form di bawah ini.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                    <input id="name" class="block w-full px-5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 focus:bg-white transition-all outline-none" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Misal: Budi Santoso">
                    @error('name')
                        <p class="mt-2 text-sm text-rose-600 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
                    <input id="email" class="block w-full px-5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 focus:bg-white transition-all outline-none" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="budi@utb.ac.id">
                    @error('email')
                        <p class="mt-2 text-sm text-rose-600 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Kata Sandi</label>
                    <input id="password" class="block w-full px-5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 focus:bg-white transition-all outline-none" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="mt-2 text-sm text-rose-600 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Sandi</label>
                    <input id="password_confirmation" class="block w-full px-5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 focus:bg-white transition-all outline-none" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi">
                    @error('password_confirmation')
                        <p class="mt-2 text-sm text-rose-600 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-4 mt-2 bg-indigo-600 text-white font-bold rounded-xl hover:bg-slate-900 hover:shadow-lg hover:shadow-slate-200 transition-all duration-300">
                    Buat Akun Admin
                </button>
            </form>

            <p class="mt-6 text-center text-sm font-bold text-slate-500">
                Sudah punya akses? 
                <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 transition-colors">Masuk di sini</a>
            </p>
        </div>
    </div>
</body>
</html>