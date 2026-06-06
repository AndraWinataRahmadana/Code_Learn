<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Code Learn</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
            <a href="{{ url('/') }}" class="flex items-center gap-2 hover:opacity-80 transition">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center text-white font-bold shadow">C</div>
                <span class="font-bold text-xl text-gray-800">Code Learn</span>
            </a>
            <a href="{{ url('/') }}" class="text-sm font-medium text-gray-500 hover:text-blue-600 transition bg-gray-100 hover:bg-blue-50 px-4 py-2 rounded-lg">
                Kembali ke Beranda
            </a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden relative">
                    <div class="h-32 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
                    
                    <div class="px-6 pb-6 relative flex flex-col items-center">
                        <div class="w-28 h-28 bg-white rounded-full p-1 shadow-lg -mt-14 relative z-10 flex items-center justify-center">
                            <div class="w-full h-full bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-4xl uppercase">
                                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                            </div>
                        </div>
                        
                        <div class="mt-5 text-center w-full">
                            <h2 class="text-2xl font-bold text-gray-900 leading-tight">{{ Auth::user()->name ?? 'Andra Winata Rahmadana' }}</h2>
                            <p class="text-gray-500 text-sm truncate">{{ Auth::user()->email ?? 'email@contoh.com' }}</p>
                        </div>

                        <div class="w-full mt-6 px-4">
                            <a href="{{ url('/edit-profile') }}" class="w-full flex justify-center items-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold py-3 rounded-xl transition duration-200 border border-blue-100 shadow-sm hover:shadow-blue-200 shadow-blue-50">
                                <span class="text-sm">Edit Profil & Nama</span>
                            </a>
                        </div>
                        
                        <div class="mt-8 space-y-4 w-full">
                            <div class="flex items-center text-gray-600 text-sm bg-gray-50 px-4 py-2.5 rounded-xl border border-gray-100">
                                <span class="mr-3">📅</span>
                                Bergabung Sejak: {{ Auth::user()->created_at ? Auth::user()->created_at->format('d M Y') : '15 Apr 2026' }}
                            </div>
                            <div class="flex items-center text-gray-600 text-sm bg-gray-50 px-4 py-2.5 rounded-xl border border-gray-100">
                                <span class="mr-3">🎓</span>
                                Status: Siswa Aktif
                            </div>
                        </div>

                        <hr class="my-6 border-gray-100 w-full">

                        <form action="{{ route('logout') }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full flex justify-center items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 font-medium py-3 rounded-xl transition duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Logout Akun
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard Belajar</h1>
                    <p class="text-gray-500 mt-1">Halo, {{ explode(' ', Auth::user()->name ?? 'User')[0] }}! Pantau perkembangan modul Anda.</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-1">2</div>
                        <div class="text-[10px] text-gray-500 font-medium uppercase tracking-wide">Kelas Aktif</div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl font-bold text-green-500 mb-1">12</div>
                        <div class="text-[10px] text-gray-400 uppercase font-bold tracking-wide">Modul Selesai</div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl font-bold text-yellow-500 mb-1">3</div>
                        <div class="text-[10px] text-gray-400 uppercase font-bold tracking-wide">Sertifikat</div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl font-bold text-indigo-500 mb-1">120</div>
                        <div class="text-[10px] text-gray-400 uppercase font-bold tracking-wide">Poin XP</div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Lanjutkan Belajar 🚀</h3>
                    
                    <div class="group flex items-center justify-between p-4 bg-gray-50 hover:bg-blue-50 rounded-2xl transition duration-200 cursor-pointer mb-3 border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center text-2xl shadow-sm">💡</div>
                            <div>
                                <h4 class="font-bold text-gray-900 group-hover:text-blue-700 transition">HTML Dasar</h4>
                                <p class="text-sm text-gray-500">Materi: Struktur Form HTML</p>
                            </div>
                        </div>
                        <div class="text-right hidden md:block">
                            <div class="text-sm font-semibold text-gray-700 mb-1">75% Selesai</div>
                            <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full" style="width: 75%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="group flex items-center justify-between p-4 bg-gray-50 hover:bg-blue-50 rounded-2xl transition duration-200 cursor-pointer border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl shadow-sm">🎨</div>
                            <div>
                                <h4 class="font-bold text-gray-900 group-hover:text-blue-700 transition">CSS Styling</h4>
                                <p class="text-sm text-gray-500">Materi: Flexbox Layout</p>
                            </div>
                        </div>
                        <div class="text-right hidden md:block">
                            <div class="text-sm font-semibold text-gray-700 mb-1">20% Selesai</div>
                            <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full" style="width: 20%"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>