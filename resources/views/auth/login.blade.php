<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Code Learn</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-auth-compat.js"></script>

    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-xl w-full max-w-md relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-10"></div>
        
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                    C
                </div>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Selamat Datang!</h2>
            <p class="text-gray-500 mt-2">Masuk ke akun Code Learn Anda.</p>
        </div>
        
        <div id="error-message" class="bg-red-50 text-red-500 p-3 rounded-lg mb-6 text-sm hidden border border-red-200"></div>

        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="anda@email.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Masukkan password Anda">
            </div>
            
            <button onclick="loginWithEmail()" id="btn-login" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 shadow-md">
                Masuk
            </button>
        </div>
        
        <div class="mt-8 relative flex items-center justify-center">
            <hr class="w-full border-gray-200">
            <span class="absolute bg-white px-4 text-sm text-gray-500">atau</span>
        </div>
        
        <button onclick="loginWithGoogle()" class="mt-6 w-full flex items-center justify-center gap-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-3 px-4 rounded-lg transition duration-300">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5">
            Masuk dengan Google
        </button>

        <p class="text-center mt-8 text-sm text-gray-600">
            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Daftar di sini</a>
        </p>
    </div>

    <script>
        // MASUKKAN KONFIGURASI FIREBASE ANDA DI SINI (Sama seperti register)
        const firebaseConfig = {
            apiKey: "AIzaSyCyN61ax7R6FKjvkN0OzumyjTY-A4wWZhs",
            authDomain: "codelearn-606b3.firebaseapp.com",
            projectId: "codelearn-606b3",
            storageBucket: "codelearn-606b3.firebasestorage.app",
            messagingSenderId: "811024640669",
            appId: "1:811024640669:web:5f7fdd6162b7f86f2b8274",
            measurementId: "G-JMJGW3BM4Z"
        };
        if (!firebase.apps.length) {
            firebase.initializeApp(firebaseConfig);
        }
        const auth = firebase.auth();

        // Menangkap error dari Backend Laravel
        async function sendTokenToLaravel(token) {
            try {
                const response = await fetch('/login/firebase', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ token: token })
                });
                const data = await response.json();
                
                if(data.status === 'success') {
                    window.location.href = data.redirect;
                } else {
                    showError("Error Laravel: " + data.message);
                    document.getElementById('btn-login').innerText = "Masuk";
                }
            } catch (err) {
                showError("Error Sistem: " + err.message);
                document.getElementById('btn-login').innerText = "Masuk";
            }
        }

        function loginWithEmail() {
            const email = document.getElementById('email').value;
            const pass = document.getElementById('password').value;
            
            if(!email || !pass) {
                showError("Harap isi email dan password!");
                return;
            }

            const btn = document.getElementById('btn-login');
            btn.innerText = "Memproses...";

            auth.signInWithEmailAndPassword(email, pass)
                .then((userCredential) => userCredential.user.getIdToken())
                .then((token) => sendTokenToLaravel(token))
                .catch((error) => {
                    showError(error.code); 
                    btn.innerText = "Masuk";
                });
        }

        function loginWithGoogle() {
            const provider = new firebase.auth.GoogleAuthProvider();
            auth.signInWithPopup(provider)
                .then((result) => result.user.getIdToken())
                .then((token) => sendTokenToLaravel(token))
                .catch((error) => showError(error.code));
        }

        function showError(code) {
            const errorDiv = document.getElementById('error-message');
            
            // Default message
            let msg = "Terjadi kesalahan: " + code; 
            
            // Firebase Update 2024: invalid-credential untuk keamanan
            if(code.includes('invalid-credential') || code.includes('user-not-found') || code.includes('wrong-password')) {
                msg = "Email atau Password yang Anda masukkan salah.";
            }
            if(code.includes('invalid-email')) msg = "Format email tidak valid.";
            if(code.includes('too-many-requests')) msg = "Terlalu banyak percobaan gagal. Coba lagi nanti.";
            
            // Menangkap error dari Laravel backend
            if(code.includes('Error Laravel') || code.includes('Error Sistem') || code.includes('Harap isi')) {
                msg = code;
            }
            
            errorDiv.innerText = msg;
            errorDiv.classList.remove('hidden');
        }
    </script>
</body>
</html>