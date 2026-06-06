<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Code Learn</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-auth-compat.js"></script>

    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-xl w-full max-w-md">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Buat Akun Baru</h2>
            <p class="text-gray-500 mt-2">Mulai perjalanan koding Anda hari ini.</p>
        </div>
        
        <div id="error-message" class="bg-red-50 text-red-500 p-3 rounded-lg mb-6 text-sm hidden border border-red-200"></div>

        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" id="name" class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Contoh: Andra Winata Rahmadana">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="anda@email.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Minimal 6 karakter">
            </div>
            
            <button onclick="registerWithEmail()" id="btn-register" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 shadow-md">
                Daftar Sekarang
            </button>
        </div>
        
        <div class="mt-8 relative flex items-center justify-center">
            <hr class="w-full border-gray-200">
            <span class="absolute bg-white px-4 text-sm text-gray-500">atau</span>
        </div>
        
        <button onclick="loginWithGoogle()" class="mt-6 w-full flex items-center justify-center gap-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-3 px-4 rounded-lg transition duration-300">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5">
            Daftar dengan Google
        </button>

        <p class="text-center mt-8 text-sm text-gray-600">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>

    <script>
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

        // FUNGSI INI SEKARANG MENGIRIM NAMA KE LARAVEL
        async function sendTokenToLaravel(token, userName) {
            try {
                const response = await fetch('/login/firebase', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    // KITA KIRIM NAMA DI SINI AGAR TIDAK JADI "SISWA BARU"
                    body: JSON.stringify({ 
                        idToken: token, 
                        name: userName 
                    })
                });
                
                const data = await response.json();
                
                if(data.status === 'success') {
                    window.location.href = data.redirect;
                } else {
                    showError("Error Laravel: " + data.message);
                    document.getElementById('btn-register').innerText = "Daftar Sekarang";
                }
            } catch (err) {
                showError("Error Sistem: " + err.message);
                document.getElementById('btn-register').innerText = "Daftar Sekarang";
            }
        }

        function registerWithEmail() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const pass = document.getElementById('password').value;
            
            if(!name || !email || !pass) {
                showError("Harap isi semua kolom!");
                return;
            }

            const btn = document.getElementById('btn-register');
            btn.innerText = "Memproses...";

            auth.createUserWithEmailAndPassword(email, pass)
                .then((userCredential) => {
                    // Update Profile di Firebase (Optional tapi bagus buat backup)
                    return userCredential.user.updateProfile({
                        displayName: name
                    }).then(() => {
                        return userCredential.user.getIdToken();
                    });
                })
                // KITA TERUSKAN NAMA KE FUNGSI KIRIM LARAVEL
                .then((token) => sendTokenToLaravel(token, name))
                .catch((error) => {
                    let msg = error.message;
                    if(msg.includes('email-already-in-use')) msg = "Email ini sudah terdaftar.";
                    if(msg.includes('weak-password')) msg = "Password minimal harus 6 karakter.";
                    
                    showError(msg);
                    btn.innerText = "Daftar Sekarang";
                });
        }

        function loginWithGoogle() {
            const provider = new firebase.auth.GoogleAuthProvider();
            auth.signInWithPopup(provider)
                .then((result) => {
                    const token = result.user.getIdToken();
                    const name = result.user.displayName;
                    return Promise.all([token, name]);
                })
                .then(([token, name]) => sendTokenToLaravel(token, name))
                .catch((error) => showError(error.message));
        }

        function showError(msg) {
            const errorDiv = document.getElementById('error-message');
            errorDiv.innerText = msg;
            errorDiv.classList.remove('hidden');
        }
    </script>
</body>
</html>