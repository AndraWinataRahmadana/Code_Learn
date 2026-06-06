<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Code Learn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js"></script>

    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl border border-gray-100 p-8">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Edit Profil</h1>
            <p class="text-gray-500 text-sm">Ubah nama tampilan akun Anda</p>
        </div>

        <div id="error-alert" class="hidden mb-4 p-4 bg-red-50 text-red-600 text-sm rounded-xl border border-red-100"></div>
        <div id="success-alert" class="hidden mb-4 p-4 bg-green-50 text-green-600 text-sm rounded-xl border border-green-100">
            Nama berhasil diperbarui! Mengalihkan...
        </div>

        <form id="editProfileForm" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap Baru</label>
                <input type="text" id="newName" value="{{ Auth::user()->name }}" 
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    placeholder="Masukkan nama baru..." required>
            </div>

            <div class="flex gap-3">
                <a href="{{ url('/profile') }}" class="flex-1 text-center py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">
                    Batal
                </a>
                <button type="submit" id="btnSave" class="flex-[2] py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <script>
        // KONFIGURASI FIREBASE ANDA
        const firebaseConfig = {
            apiKey: "AIzaSyCyN61ax7R6FKjvkN0OzumyjTY-A4wWZhs",
            authDomain: "codelearn-606b3.firebaseapp.com",
            projectId: "codelearn-606b3",
            storageBucket: "codelearn-606b3.firebasestorage.app",
            messagingSenderId: "811024640669",
            appId: "1:811024640669:web:5f7fdd6162b7f86f2b8274",
            measurementId: "G-JMJGW3BM4Z"
        };
        
        firebase.initializeApp(firebaseConfig);
        const auth = firebase.auth();

        document.getElementById('editProfileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const newName = document.getElementById('newName').value;
            const btn = document.getElementById('btnSave');
            const errorAlert = document.getElementById('error-alert');
            const successAlert = document.getElementById('success-alert');

            btn.innerText = "Menyimpan...";
            btn.disabled = true;

            // 1. Update di Firebase SDK
            const user = auth.currentUser;

            if (user) {
                user.updateProfile({
                    displayName: newName
                }).then(() => {
                    // 2. Beritahu Laravel agar session di PHP juga berubah
                    return fetch("{{ url('/login/firebase') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            idToken: user.za, // Token Firebase
                            name: newName,
                            email: user.email
                        })
                    });
                }).then(response => {
                    if (response.ok) {
                        successAlert.classList.remove('hidden');
                        setTimeout(() => {
                            window.location.href = "{{ url('/profile') }}";
                        }, 1500);
                    }
                }).catch(error => {
                    errorAlert.innerText = error.message;
                    errorAlert.classList.remove('hidden');
                    btn.innerText = "Simpan Perubahan";
                    btn.disabled = false;
                });
            } else {
                errorAlert.innerText = "Sesi berakhir. Silakan login ulang.";
                errorAlert.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>