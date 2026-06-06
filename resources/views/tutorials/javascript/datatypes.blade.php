@extends('layouts.main')
@section('title', 'Tipe Data Javascript')
@section('content')
    <h2>Tipe Data JavaScript</h2>
    <p>Variabel JavaScript dapat menyimpan berbagai jenis data. Tipe data yang paling umum adalah:</p>
    <ul>
        <li><b>String:</b> Teks, ditulis di dalam tanda kutip. Cth: <code>"Halo"</code>.</li>
        <li><b>Number:</b> Angka, baik integer maupun desimal. Cth: <code>100</code> atau <code>3.14</code>.</li>
        <li><b>Boolean:</b> Hanya memiliki dua nilai: <code>true</code> (benar) atau <code>false</code> (salah).</li>
        <li><b>Object:</b> Kumpulan data yang lebih kompleks.</li>
        <li><b>Array:</b> Daftar nilai.</li>
    </ul><pre><code class="language-js">let teks = "Halo Dunia";     // Tipe data String
let angka = 123;           // Tipe data Number
let benar = true;          // Tipe data Boolean
let mobil = {merk: "Toyota", warna: "Merah"}; // Tipe data Object
let buah = ["Apel", "Jeruk", "Mangga"]; // Tipe data Array

console.log(typeof teks);   // Output: string
console.log(typeof angka);  // Output: number
console.log(typeof benar);  // Output: boolean</code></pre>
@endsection