@extends('layouts.main')

@section('title', 'Belajar JavaScript')

@section('content')
    <h1>Belajar JavaScript</h1>
    <p>JavaScript (sering disingkat <code>JS</code>) adalah bahasa pemrograman yang membuat website menjadi interaktif.</p>
    <p>Jika HTML adalah fondasi (struktur) dan CSS adalah dekorasi (tampilan), maka JavaScript adalah mesin (logika) yang membuatnya berfungsi.</p>
    <hr>

    <h2>Output JavaScript</h2>
    <p>JavaScript dapat "menampilkan" data dengan beberapa cara:</p>
    <ul>
        <li><code>console.log()</code>: Menulis output di konsol browser (paling umum untuk debugging).</li>
        <li><code>document.getElementById().innerHTML</code>: Mengubah konten elemen HTML.</li>
        <li><code>alert()</code>: Menampilkan kotak peringatan (pop-up).</li>
    </ul>

    <h3>Contoh <code>console.log()</code></h3>
    <p>Tekan F12 di browser Anda untuk membuka konsol dan melihat outputnya.</p>
    <pre><code class="language-js">// Ini adalah komentar di JavaScript
console.log("Halo, ini dari JavaScript!");

// Anda juga bisa melakukan operasi matematika
console.log(5 + 10); // Output: 15</code></pre>

    <h2>Variabel JavaScript (let, const, var)</h2>
    <p>Variabel adalah "wadah" untuk menyimpan data. Di JS modern, kita menggunakan <code>let</code> (untuk nilai yang bisa berubah) dan <code>const</code> (untuk nilai yang tetap).</p>
    <pre><code class="language-js">// Menggunakan let
let nama = "Budi";
nama = "Siti"; // Nilai 'let' bisa diubah
console.log(nama); // Output: Siti

// Menggunakan const (konstan)
const umur = 20;
// umur = 21; // Baris ini akan error, karena 'const' tidak bisa diubah
console.log(umur); // Output: 20</code></pre>

@endsection