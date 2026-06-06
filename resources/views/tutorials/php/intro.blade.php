@extends('layouts.main')

@section('title', 'Belajar PHP')

@section('content')
    <h1>Belajar PHP</h1>
    <p>PHP adalah singkatan dari <code>Hypertext Preprocessor</code>. Ini adalah bahasa pemrograman *server-side* yang sangat populer, terutama untuk pengembangan web.</p>
    <p>Laravel, framework yang sedang kita gunakan, juga dibangun menggunakan PHP!</p>
    <hr>

    <h2>Apa itu PHP?</h2>
    <ul>
        <li>PHP berjalan di server, bukan di browser pengguna (seperti JavaScript).</li>
        <li>PHP dapat menghasilkan konten HTML dinamis.</li>
        <li>PHP dapat terhubung ke database untuk menyimpan dan mengambil data.</li>
        <li>PHP gratis dan open-source.</li>
    </ul>

    <h3>Sintaks Dasar PHP</h3>
    <p>Skrip PHP dimulai dengan <code>&lt;?php</code> dan diakhiri dengan <code>?&gt;</code>. Perintah dasarnya untuk mencetak teks ke HTML adalah <code>echo</code>.</p>
    
    <pre><code class="language-php">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;

    &lt;h1&gt;Halaman PHP Pertama Saya&lt;/h1&gt;

    &lt;?php
        // Ini adalah komentar di PHP
        echo "Halo, ini dicetak oleh PHP!";
    ?&gt;

&lt;/body&gt;
&lt;/html&gt;</code></pre>

    <h3>Variabel di PHP</h3>
    <p>Variabel di PHP selalu diawali dengan tanda dolar (<code>$</code>) diikuti dengan nama variabel.</p>

    <pre><code class="language-php">&lt;?php
$txt = "Code Learn";
$x = 5;
$y = 10.5;

echo "Saya sedang belajar di " . $txt; // Output: Saya sedang belajar di Code Learn
echo "&lt;br&gt;"; // Mencetak tag <br> HTML
echo $x + $y; // Output: 15.5
?&gt;</code></pre>
    <p>Perhatikan bahwa kita menggunakan titik (<code>.</code>) untuk menggabungkan string (teks).</p>
@endsection