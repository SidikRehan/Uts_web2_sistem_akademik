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
        /* Custom Scrollbar untuk log aktivitas */
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; rounded: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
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
        
        <div class="relative overflow-hidden bg-white border border-slate-200 rounded-[2rem] p-8 mb-8 shadow-sm">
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
            
            <a href="{{ route('jurusan.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 hover:shadow-md hover:border-indigo-300 transition-all">
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all">🏢</div>
                <div>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Total Jurusan</p>
                    <div class="flex items-baseline gap-1">
                        <h3 class="text-2xl font-black text-slate-800 group-hover:text-indigo-600 transition-colors">{{ \App\Models\Jurusan::count() }}</h3>
                        <span class="text-xs font-bold text-slate-500 group-hover:text-indigo-400">Prodi</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('mahasiswa.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 hover:shadow-md hover:border-blue-300 transition-all">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all">🧑‍🎓</div>
                <div>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Mahasiswa Aktif</p>
                    <div class="flex items-baseline gap-1">
                        <h3 class="text-2xl font-black text-slate-800 group-hover:text-blue-600 transition-colors">{{ \App\Models\Mahasiswa::count() }}</h3>
                        <span class="text-xs font-bold text-slate-500 group-hover:text-blue-400">Orang</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('matakuliah.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 hover:shadow-md hover:border-amber-300 transition-all">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl group-hover:scale-110 group-hover:bg-amber-600 group-hover:text-white transition-all">📖</div>
                <div>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Mata Kuliah</p>
                    <div class="flex items-baseline gap-1">
                        <h3 class="text-2xl font-black text-slate-800 group-hover:text-amber-600 transition-colors">{{ \App\Models\Matakuliah::count() }}</h3>
                        <span class="text-xs font-bold text-slate-500 group-hover:text-amber-400">Modul</span>
                    </div>
                </div>
            </a>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">🛡️</div>
                <div>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Keamanan</p>
                    <div class="flex items-baseline gap-1">
                        <h3 class="text-lg font-black text-emerald-600">Terproteksi</h3>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="mb-4 flex items-center gap-3">
            <div class="w-6 h-1 bg-indigo-500 rounded-full"></div>
            <h2 class="text-lg font-black text-slate-900 tracking-tight">Modul Master Data</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <a href="{{ route('jurusan.index') }}" class="group bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:border-indigo-100 transition-all duration-300 flex flex-col h-full relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out z-0"></div>
                <div class="w-14 h-14 bg-slate-900 rounded-xl flex items-center justify-center text-2xl mb-6 shadow-md group-hover:bg-indigo-600 transition-colors relative z-10">
                    🏢
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 relative z-10">Master Jurusan</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow relative z-10">Kelola program studi, nama jurusan, dan perbarui status akreditasi institusi.</p>
                <div class="text-sm font-bold text-indigo-600 group-hover:text-indigo-800 flex items-center gap-1 mt-auto relative z-10">
                    Buka Tabel Master <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </a>

            <a href="{{ route('mahasiswa.index') }}" class="group bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:border-blue-100 transition-all duration-300 flex flex-col h-full relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out z-0"></div>
                <div class="w-14 h-14 bg-slate-900 rounded-xl flex items-center justify-center text-2xl mb-6 shadow-md group-hover:bg-blue-600 transition-colors relative z-10">
                    🧑‍🎓
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 relative z-10">Master Mahasiswa</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow relative z-10">Manajemen database mahasiswa. Input NIM, Nama, dan relasikan ke jurusan.</p>
                <div class="text-sm font-bold text-blue-600 group-hover:text-blue-800 flex items-center gap-1 mt-auto relative z-10">
                    Buka Tabel Master <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </a>

            <a href="{{ route('matakuliah.index') }}" class="group bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:border-amber-100 transition-all duration-300 flex flex-col h-full relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out z-0"></div>
                <div class="w-14 h-14 bg-slate-900 rounded-xl flex items-center justify-center text-2xl mb-6 shadow-md group-hover:bg-amber-600 transition-colors relative z-10">
                    📖
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 relative z-10">Master Mata Kuliah</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow relative z-10">Pengelolaan data SKS dan mata kuliah. Relasikan ke data jurusan yang valid.</p>
                <div class="text-sm font-bold text-amber-600 group-hover:text-amber-800 flex items-center gap-1 mt-auto relative z-10">
                    Buka Tabel Master <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                
                <div>
                    <div class="mb-4 flex items-center gap-3">
                        <div class="w-6 h-1 bg-rose-500 rounded-full"></div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight">Manajemen Pengguna</h2>
                    </div>
                    <div class="bg-white p-8 rounded-[2rem] border-2 border-dashed border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-6 hover:border-rose-300 transition-all duration-300 shadow-sm hover:shadow-md">
                        <div class="flex items-center gap-5">
                            <div class="w-14 h-14 bg-rose-50 rounded-2xl flex items-center justify-center text-2xl text-rose-600 shadow-inner shrink-0">🛡️</div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 mb-1">Registrasi Staf Baru</h3>
                                <p class="text-slate-500 text-sm leading-relaxed">
                                    Tambahkan akun administrator baru. Fitur ini aman dan terenkripsi.
                                </p>
                            </div>
                        </div>
                        <div class="w-full sm:w-auto mt-2 sm:mt-0">
                            <a href="{{ route('register') }}" class="flex items-center justify-center w-full sm:w-auto px-6 py-3 bg-slate-900 text-white text-sm font-bold rounded-xl hover:bg-rose-600 transition-colors shadow-lg whitespace-nowrap">
                                + Tambah Admin
                            </a>
                        </div>
                    </div>
                </div>
        </div>
    </div>
        <div class="mt-16 pt-6 border-t border-slate-200 text-center flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">
                Dev: Muhammad Sidik Rehan Pratama
                /Teknik Informatika - UTB 2026
            </p>
        </div>

    
</body>
</html>