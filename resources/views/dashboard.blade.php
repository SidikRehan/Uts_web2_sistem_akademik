<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="antialiased">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold">
                            U
                        </div>
                        <span class="font-bold text-slate-800 tracking-tight">Sistem Akademik</span>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-slate-600">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-bold text-rose-500 hover:text-rose-700 transition-colors">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <div class="relative overflow-hidden bg-white border border-slate-200 rounded-[2rem] p-8 mb-10 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <nav class="flex mb-3" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-indigo-600">
                            <li>UTB Sistem</li>
                            <li><span class="mx-1 text-slate-300">/</span></li>
                            <li>Admin Panel</li>
                        </ol>
                    </nav>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2">
                        Dashboard Administrator
                    </h1>
                    <p class="text-slate-500 text-sm">Selamat bertugas, {{ Auth::user()->name }}. Anda memiliki hak akses penuh.</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-emerald-500 uppercase tracking-widest flex items-center justify-end gap-1 mb-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Online
                        </p>
                        <p class="text-sm font-semibold text-slate-700">Database Ready</p>
                    </div>
                    <div class="h-10 w-[1px] bg-slate-200 hidden sm:block"></div>
                    <div class="w-12 h-12 bg-slate-900 rounded-xl flex items-center justify-center text-white text-lg font-bold shadow-md">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-xl">🎓</div>
                <div>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Data Jurusan</p>
                    <h3 class="text-lg font-bold text-slate-800">Tersedia</h3>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-xl">👥</div>
                <div>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Mahasiswa</p>
                    <h3 class="text-lg font-bold text-slate-800">Tersedia</h3>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-xl">📚</div>
                <div>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Mata Kuliah</p>
                    <h3 class="text-lg font-bold text-slate-800">Tersedia</h3>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-xl">🛡️</div>
                <div>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Keamanan</p>
                    <h3 class="text-lg font-bold text-emerald-600">Auth Aktif</h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('jurusan.index') }}" class="group bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:border-indigo-100 transition-all duration-300 flex flex-col h-full">
                <div class="w-14 h-14 bg-slate-900 rounded-xl flex items-center justify-center text-2xl mb-6 shadow-md group-hover:bg-indigo-600 transition-colors">
                    🏢
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Master Jurusan</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">Kelola program studi, nama jurusan, dan perbarui status akreditasi dengan sistem yang terintegrasi.</p>
                <div class="text-sm font-bold text-indigo-600 group-hover:text-indigo-800 flex items-center gap-1 mt-auto">
                    Buka Tabel Master <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </a>

            <a href="{{ route('mahasiswa.index') }}" class="group bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:border-indigo-100 transition-all duration-300 flex flex-col h-full">
                <div class="w-14 h-14 bg-slate-900 rounded-xl flex items-center justify-center text-2xl mb-6 shadow-md group-hover:bg-indigo-600 transition-colors">
                    🧑‍🎓
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Master Mahasiswa</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">Manajemen database mahasiswa. Input NIM, Nama, dan relasikan ke tabel jurusan yang terdaftar.</p>
                <div class="text-sm font-bold text-indigo-600 group-hover:text-indigo-800 flex items-center gap-1 mt-auto">
                    Buka Tabel Master <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </a>

            <a href="{{ route('matakuliah.index') }}" class="group bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:border-indigo-100 transition-all duration-300 flex flex-col h-full">
                <div class="w-14 h-14 bg-slate-900 rounded-xl flex items-center justify-center text-2xl mb-6 shadow-md group-hover:bg-indigo-600 transition-colors">
                    📖
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Master Mata Kuliah</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">Pengelolaan data SKS dan mata kuliah. Relasikan dengan benar ke data jurusan yang valid.</p>
                <div class="text-sm font-bold text-indigo-600 group-hover:text-indigo-800 flex items-center gap-1 mt-auto">
                    Buka Tabel Master <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </a>
        </div>

        <div class="mt-12 pt-6 border-t border-slate-200 text-center">
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">
                Dev: Muhammad Sidik Rehan Pratama
            </p>
        </div>

    </div>
</body>
</html>