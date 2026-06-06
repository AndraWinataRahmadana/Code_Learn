@extends('layouts.main')

@section('title', 'Belajar CSS')

@section('content')
    <h1>Belajar CSS</h1>
    <p>CSS adalah singkatan dari <code>Cascading Style Sheets</code>.</p>
    <p>CSS adalah bahasa yang kita gunakan untuk menata dan memberi gaya pada halaman HTML. CSS memberi tahu browser cara menampilkan elemen HTML—seperti warna, font, tata letak, dan lainnya.</p>
    <hr>

    <h2>Mengapa Menggunakan CSS?</h2>
    <p>Dengan CSS, Anda dapat mengontrol tampilan dari beberapa halaman web sekaligus. CSS memisahkan presentasi (tampilan) dari konten (HTML), yang membuat kode lebih mudah dikelola.</p>

    <h3>Sintaks CSS</h3>
    <p>Sintaks CSS terdiri dari sebuah <b>selektor</b> dan sebuah <b>blok deklarasi</b>:</p>
    <ul>
        <li><b>Selektor:</b> Menunjuk ke elemen HTML yang ingin Anda beri gaya (misalnya <code>h1</code>, <code>p</code>, atau class <code>.contoh</code>).</li>
        <li><b>Blok Deklarasi:</b> Berisi satu atau lebih deklarasi yang dipisahkan titik koma (<code>;</code>).</li>
        <li><b>Deklarasi:</b> Terdiri dari <b>properti</b> (misalnya <code>color</code>) dan <b>nilai</b> (misalnya <code>blue</code>).</li>
    </ul>

    <h3>Contoh Kode CSS Sederhana</h3>
    <p>Ini adalah contoh kode CSS untuk mengubah warna semua elemen <code>p</code> (paragraf) menjadi merah.</p>
    
    <pre><code class="language-css">/* Ini adalah selektor */
p {
    color: red;           /* Ini adalah deklarasi */
    font-size: 16px;      /* Ini deklarasi kedua */
}

/* Selektor untuk elemen h1 */
h1 {
    color: blue;
    border-bottom: 1px solid black;
}</code></pre>

    <h2>Tiga Cara Menyisipkan CSS</h2>
    <ol>
        <li><b>External CSS:</b> Menggunakan file <code>.css</code> terpisah (seperti yang kita lakukan sekarang!). Ini cara terbaik.</li>
        <li><b>Internal CSS:</b> Menggunakan tag <code>&lt;style&gt;</code> di dalam S<code>&lt;head&gt;</code> HTML.</li>
        <li><b>Inline CSS:</b> Menggunakan atribut <code>style</code> langsung di tag HTML (misal <code>&lt;p style="color:red;"&gt;</code>).</li>
    </ol>
@endsection