@extends('layouts.main')

@section('title', 'Belajar HTML')

@section('content')
    <h1>Belajar HTML</h1>
    <p>HTML adalah singkatan dari <code>HyperText Markup Language</code>.</p>
    <p>HTML adalah bahasa markup standar untuk membuat halaman Web.</p>
    <hr>

    <h2>Apa itu HTML?</h2>
    <ul>
        <li>HTML mendeskripsikan struktur halaman Web.</li>
        <li>HTML terdiri dari serangkaian elemen.</li>
        <li>Elemen HTML memberi tahu browser cara menampilkan konten.</li>
    </ul>

    <h3>Contoh Dokumen HTML Sederhana</h3>
    <p>Ini adalah contoh struktur dokumen HTML dasar:</p>
    
    <pre><code class="language-html">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;Judul Halaman&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;h1&gt;Ini adalah Heading&lt;/h1&gt;
    &lt;p&gt;Ini adalah paragraf.&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>

    <h2>Elemen HTML</h2>
    <p>Elemen HTML didefinisikan oleh *tag awal*, *sedikit konten*, dan *tag akhir*.</p>
    <p>Contoh: <code>&lt;p&gt;</code>Ini adalah paragraf.<code>&lt;/p&gt;</code></p>
    <ul>
        <li><code>&lt;p&gt;</code> adalah tag awal.</li>
        <li><code>Ini adalah paragraf.</code> adalah konten.</li>
        <li><code>&lt;/p&gt;</code> adalah tag akhir.</li>
    </ul>
    <p>Beberapa elemen HTML tidak memiliki konten (disebut *empty elements*), seperti <code>&lt;br&gt;</code> (ganti baris) atau <code>&lt;img&gt;</code> (gambar).</p>

@endsection