@extends('layouts.main')
@section('title', 'Atribut HTML')
@section('content')
    <h1>Atribut HTML</h1>
    <p>Atribut memberikan informasi tambahan tentang elemen HTML dan selalu ditempatkan di *tag awal*.</p>
    <p>Atribut biasanya datang dalam pasangan nama/nilai seperti: <code>nama="nilai"</code>.</p>
    <hr>

    <h3>Contoh Atribut <code>href</code> (Link)</h3>
    <p>Tag <code>&lt;a&gt;</code> (anchor) mendefinisikan sebuah hyperlink. Atribut <code>href</code> menentukan URL tujuan:</p>
    <pre><code class="language-html">&lt;a href="https://www.google.com"&gt;Ini adalah link ke Google&lt;/a&gt;</code></pre>

    <h3>Contoh Atribut <code>src</code> (Gambar)</h3>
    <p>Tag <code>&lt;img&gt;</code> digunakan untuk menampilkan gambar. Atribut <code>src</code> menentukan sumber (URL) gambar:</p>
    <pre><code class="language-html">&lt;img src="url_gambar.jpg" alt="Teks deskripsi gambar"&gt;</code></pre>

    <h3>Contoh Atribut <code>width</code> dan <code>height</code></h3>
    <p>Atribut ini memberikan informasi ukuran (dalam piksel) untuk elemen seperti gambar.</p>
    <pre><code class="language-html">&lt;img src="url_gambar.jpg" alt="Logo" width="250" height="100"&gt;</code></pre>
@endsection