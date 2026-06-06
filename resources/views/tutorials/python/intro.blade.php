@extends('layouts.main')

@section('title', 'Belajar Python')

@section('content')
    <h1>Belajar Python</h1>
    <p>Python adalah bahasa pemrograman serbaguna tingkat tinggi yang populer. Filosofinya menekankan keterbacaan kode (code readability) dengan sintaks yang sangat bersih.</p>
    <p>Python digunakan di banyak bidang: pengembangan web (seperti Django & Flask), *data science*, *machine learning*, otomatisasi skrip, dan banyak lagi.</p>
    <hr>

    <h2>Mengapa Belajar Python?</h2>
    <ul>
        <li><b>Mudah Dipelajari:</b> Sintaksnya bersih dan mirip bahasa Inggris.</li>
        <li><b>Serbaguna:</b> Bisa digunakan untuk hampir semua hal.</li>
        <li><b>Komunitas Besar:</b> Banyak library dan framework, serta dukungan komunitas yang kuat.</li>
    </ul>

    <h3>Contoh Kode Python</h3>
    <p>Python terkenal dengan sintaksnya yang sederhana. Perhatikan tidak ada titik koma (<code>;</code>) atau kurung kurawal (<code>{}</code>) untuk blok kode.</p>

    <pre><code class="language-python"># Ini adalah komentar di Python

# Mendefinisikan variabel
nama = "Code Learn"
umur = 1

# Mencetak ke konsol
print(f"Selamat datang di {nama}!")

# Definisi fungsi
def sapa(pengguna):
    if pengguna == "Admin":
        print("Halo, Admin!")
    else:
        print(f"Halo, {pengguna}!")

# Memanggil fungsi
sapa("Admin")
sapa("User")
</code></pre>
@endsection