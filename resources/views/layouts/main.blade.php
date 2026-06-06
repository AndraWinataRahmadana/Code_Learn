<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Belajar Koding') - Code Learn</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet" />
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* CSS Ajaib untuk merapikan teks materi */
        .content-materi h1 { font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; color: #111827; }
        .content-materi h2 { font-size: 1.75rem; font-weight: 600; margin-top: 2.5rem; margin-bottom: 1rem; color: #1f2937; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem; }
        .content-materi p { margin-bottom: 1.25rem; color: #4b5563; line-height: 1.8; font-size: 1.05rem; }
        .content-materi ul { list-style-type: disc; margin-left: 1.5rem; margin-bottom: 1.5rem; color: #4b5563; line-height: 1.8; }
        .content-materi li { margin-bottom: 0.5rem; }
        
        /* Penyesuaian border untuk box kode agar lebih rapi */
        .content-materi pre[class*="language-"] {
            border-radius: 0.75rem;
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #374151;
            font-size: 0.95rem;
        }
        
        /* Highlight untuk teks kode singkat di dalam paragraf */
        .content-materi p code:not([class*="language-"]), .content-materi li code:not([class*="language-"]) { 
            background-color: #f3f4f6; 
            color: #ef4444; 
            padding: 0.2rem 0.4rem; 
            border-radius: 0.25rem; 
            font-size: 0.9em; 
            border: 1px solid #e5e7eb; 
            font-family: 'Courier New', Courier, monospace;
        }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden selection:bg-blue-200">

    <aside class="w-72 bg-white border-r border-gray-200 flex flex-col h-full shadow-sm z-20">
        <div class="h-20 flex items-center px-6 border-b border-gray-100">
            <a href="{{ url('/') }}" class="flex items-center gap-3 hover:opacity-80 transition">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold shadow-md">
                    C
                </div>
                <span class="font-bold text-2xl bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">Code Learn</span>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5 custom-scrollbar">
            <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Beranda
            </a>
            
            <div class="pt-6 pb-2">
                <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Materi Tersedia</p>
            </div>
            
            <a href="{{ url('/belajar/html') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->is('belajar/html*') ? 'bg-blue-50 text-blue-700 shadow-sm border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} transition">
                <span class="text-lg">💡</span> Belajar HTML
            </a>
            <a href="{{ url('/belajar/css') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->is('belajar/css*') ? 'bg-blue-50 text-blue-700 shadow-sm border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} transition">
                <span class="text-lg">🎨</span> Belajar CSS
            </a>
            <a href="{{ url('/belajar/javascript') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->is('belajar/javascript*') ? 'bg-blue-50 text-blue-700 shadow-sm border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} transition">
                <span class="text-lg">⚡</span> Belajar JavaScript
            </a>
            <a href="{{ url('/belajar/php') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->is('belajar/php*') ? 'bg-blue-50 text-blue-700 shadow-sm border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} transition">
                <span class="text-lg">🐘</span> Belajar PHP
            </a>
            <a href="{{ url('/belajar/react') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->is('belajar/react*') ? 'bg-blue-50 text-blue-700 shadow-sm border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} transition">
                <span class="text-lg">⚛️</span> Belajar React
            </a>
            <a href="{{ url('/belajar/python') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->is('belajar/python*') ? 'bg-blue-50 text-blue-700 shadow-sm border border-blue-100' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} transition">
                <span class="text-lg">🐍</span> Belajar Python
            </a>
        </nav>
    </aside>

    <main class="flex-1 h-full overflow-y-auto bg-white relative">
        <header class="h-20 border-b border-gray-100 flex items-center justify-between px-10 bg-white/80 backdrop-blur-md sticky top-0 z-10">
            <div class="text-sm font-medium text-gray-500 bg-gray-100 px-4 py-2 rounded-lg">
                Modul Pembelajaran
            </div>
            <a href="{{ url('/profile') }}" class="flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-blue-600 transition">
                <div class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center uppercase font-bold text-xs">
                    {{ Auth::check() ? substr(Auth::user()->name, 0, 1) : 'U' }}
                </div>
                {{ Auth::check() ? Auth::user()->name : 'Tamu' }}
            </a>

            </a>
        </header>

        <div class="px-10 py-8 pb-20 max-w-5xl content-materi">
            @yield('content')
        </div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>
</body>
</html>