@extends('layouts.main')
@section('title', 'Selector CSS')
@section('content')
    <h1>Selector CSS</h1>
    <p>Selector CSS digunakan untuk "menemukan" (atau memilih) elemen HTML yang ingin Anda beri gaya.</p>
    <p>Kita membagi selector menjadi lima kategori:</p>
    <ul>
        <li><b>Simple selectors</b> (memilih elemen berdasarkan nama, id, class)</li>
        <li><b>Combinator selectors</b> (memilih elemen berdasarkan hubungan spesifik di antara mereka)</li>
        <li><b>Pseudo-class selectors</b> (memilih elemen berdasarkan status tertentu, misal <code>:hover</code>)</li>
        <li><b>Pseudo-elements selectors</b> (memilih dan menata bagian tertentu dari elemen, misal <code>::first-line</code>)</li>
        <li><b>Attribute selectors</b> (memilih elemen berdasarkan atribut atau nilai atribut)</li>
    </ul>
    <hr>
    
    <h3>Contoh Selector Paling Umum</h3>
    
    <h4>1. Selector Elemen (Nama Tag)</h4>
    <p>Memilih semua elemen <code>&lt;p&gt;</code> di halaman.</p>
    <pre><code class="language-css">p {
  text-align: center;
  color: red;
}</code></pre>

    <h4>2. Selector ID</h4>
    <p>Memilih elemen dengan ID spesifik. Gunakan karakter hash (<code>#</code>).</p>
    <pre><code class="language-css">#para1 {
  text-align: center;
  color: red;
}</code></pre>

    <h4>3. Selector Class</h4>
    <p>Memilih elemen dengan class spesifik. Gunakan karakter titik (<code>.</code>).</p>
    <pre><code class="language-css">.center {
  text-align: center;
  color: red;
}</code></pre>
@endsection