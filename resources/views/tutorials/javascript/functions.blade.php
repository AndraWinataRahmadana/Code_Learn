@extends('layouts.main')
@section('title', 'Function Javascript')
@section('content')
<h2>Function JavaScript</h2>
    <p>Function adalah blok kode yang dirancang untuk melakukan tugas tertentu. Function akan dieksekusi ketika "dipanggil".</p>
    <p>Function sangat berguna untuk menggunakan ulang kode (reusability).</p>
    <pre><code class="language-js">// 1. Mendefinisikan fungsi
function sapa(nama) {
  return "Halo, " + nama + "! Selamat datang di Code Learn.";
}

// 2. Memanggil fungsi dan menyimpan hasilnya di variabel
let pesanUntukBudi = sapa("Budi");
let pesanUntukAna = sapa("Ana");

// 3. Menampilkan hasilnya
console.log(pesanUntukBudi);
console.log(pesanUntukAna);

// Output:
// Halo, Budi! Selamat datang di Code Learn.
// Halo, Ana! Selamat datang di Code Learn.</code></pre>
@endsection