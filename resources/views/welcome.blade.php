<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin Akademik - UTB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full px-6">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-900 rounded-2xl mb-4 shadow-lg shadow-slate-300">
                <span class="text-3xl">🏛️</span>
            </div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2">
                Portal <span class="text-indigo-600">Administrator</span>
            </h1>
            <p class="text-slate-500 font-medium">Sistem Informasi Akademik • Bagian Tata Usaha</p>
        </div>
        
        <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 mb-8">
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 mb-8 text-center">
                <p class="text-xs font-bold text-indigo-800 uppercase tracking-widest mb-1">Akses Terbatas</p>
                <p class="text-sm text-indigo-600">Hanya untuk Staf Akademik & Superadmin.</p>
            </div>
            
            @if (Route::has('login'))
                <div class="space-y-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="flex items-center justify-center w-full px-6 py-4 bg-slate-900 text-white rounded-xl font-bold hover:bg-slate-800 transition-all shadow-lg shadow-slate-200 group">
                            Masuk ke Panel Kendali
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center px-6 py-4 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200">Login Administrator</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="block w-full text-center px-6 py-4 bg-white text-slate-600 border-2 border-slate-100 rounded-xl font-bold hover:bg-slate-50 hover:border-slate-200 transition-all">Daftar Admin Baru</a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
        
        <div class="text-center">
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Dev: Muhammad Sidik Rehan Pratama</p>
            <p class="text-slate-400 text-[10px] mt-1">UTS Web 2 © 2026</p>
        </div>
    </div>
</body>
</html>