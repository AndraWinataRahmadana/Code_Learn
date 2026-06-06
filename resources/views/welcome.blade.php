<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code Learn - Belajar Koding dari Nol</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased selection:bg-blue-200">

    <nav class="bg-white border-b border-gray-200 fixed w-full z-50 top-0 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-2 cursor-pointer">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg">
                        C
                    </div>
                    <span class="font-bold text-2xl bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">
                        Code Learn
                    </span>
                </div>

                <div class="flex items-center gap-4">
                    @guest
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition px-3 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-full font-medium transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            Daftar Sekarang
                        </a>
                    @endguest

                    @auth
                        <div class="text-sm text-gray-600 hidden sm:block">
                            Halo, <span class="font-semibold text-gray-800">{{ Auth::user()->name }}</span>
                        </div>
                        <a href="{{ route('profile') }}" class="bg-indigo-100 text-indigo-700 hover:bg-indigo-200 px-5 py-2 rounded-full font-medium transition">
                            Profil Saya
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="text-red-500 hover:text-red-700 font-medium px-3 py-2 transition">
                                Keluar
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-gradient-to-br from-indigo-50 via-white to-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight mb-6">
                Mulai Perjalanan Karir IT Anda <br class="hidden md:block">
                <span class="text-blue-600">Bersama Kami.</span>
            </h1>
            <p class="mt-4 max-w-2xl text-lg md:text-xl text-gray-500 mx-auto mb-10">
                Platform interaktif untuk belajar koding dari dasar dalam Bahasa Indonesia. Bangun portofolio dan asah skill Anda sekarang.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#materi" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-bold text-lg transition shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                    Mulai Belajar Gratis
                </a>
            </div>
        </div>
    </div>

    <div id="materi" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Pilih Alur Belajar Anda</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">Kami menyediakan berbagai bahasa pemrograman yang paling dibutuhkan oleh industri saat ini. Pilih dan kuasai!</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <a href="{{ url('/belajar/html') }}" class="group bg-white border border-gray-100 rounded-3xl p-8 hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-orange-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm">
                        💡
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Belajar HTML</h3>
                    <p class="text-gray-500 leading-relaxed">Mulai dari nol. Pelajari struktur dasar dari semua halaman web di internet untuk membangun pondasi yang kuat.</p>
                </a>

                <a href="{{ url('/belajar/css') }}" class="group bg-white border border-gray-100 rounded-3xl p-8 hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm">
                        🎨
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Belajar CSS</h3>
                    <p class="text-gray-500 leading-relaxed">Buat website Anda terlihat memukau. Pelajari tata letak, warna, dan animasi untuk menghidupkan HTML Anda.</p>
                </a>

                <a href="{{ url('/belajar/javascript') }}" class="group bg-white border border-gray-100 rounded-3xl p-8 hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="w-16 h-16 bg-yellow-100 text-yellow-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm">
                        ⚡
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Belajar JavaScript</h3>
                    <p class="text-gray-500 leading-relaxed">Jadikan website interaktif. Pelajari bahasa pemrograman inti yang menggerakkan antarmuka web dinamis.</p>
                </a>

                <a href="{{ url('/belajar/php') }}" class="group bg-white border border-gray-100 rounded-3xl p-8 hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm">
                        🐘
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Belajar PHP</h3>
                    <p class="text-gray-500 leading-relaxed">Bangun sistem backend yang handal. Pelajari bahasa pemrosesan server-side yang menenagai sistem seperti Laravel.</p>
                </a>

                <a href="{{ url('/belajar/react') }}" class="group bg-white border border-gray-100 rounded-3xl p-8 hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-cyan-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="w-16 h-16 bg-cyan-100 text-cyan-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm">
                        ⚛️
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Belajar React</h3>
                    <p class="text-gray-500 leading-relaxed">Bangun antarmuka pengguna (UI) modern berupa Single Page Application (SPA) yang sangat cepat.</p>
                </a>

                <a href="{{ url('/belajar/python') }}" class="group bg-white border border-gray-100 rounded-3xl p-8 hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-green-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm">
                        🐍
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Belajar Python</h3>
                    <p class="text-gray-500 leading-relaxed">Bahasa serbaguna untuk segalanya. Mulai dari pemrosesan data, kecerdasan buatan (AI), hingga pengembangan web.</p>
                </a>

            </div>
        </div>
    </div>

    <footer class="bg-gray-900 text-gray-400 py-12 text-center">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; {{ date('Y') }} Code Learn. Platform Edukasi Teknologi Indonesia.</p>
        </div>
    </footer>

</body>
</html>