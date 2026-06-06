@extends('layouts.main')
@section('title', 'Variabel PHP')
@section('content')
    <h1>Variabel PHP</h1>
    <p>Variabel adalah "wadah" untuk menyimpan informasi. Di PHP, variabel selalu diawali dengan tanda <code>$</code>.</p>
    <hr>
    
    <h3>Aturan Variabel PHP</h3>
    <ul>
        <li>Variabel dimulai dengan tanda <code>$</code>, diikuti dengan nama variabel.</li>
        <li>Nama variabel harus diawali dengan huruf atau karakter underscore (<code>_</code>).</li>
        <li>Nama variabel *case-sensitive* (<code>$umur</code> dan <code>$UMUR</code> adalah dua variabel berbeda).</li>
    </ul>

    <h3>Contoh Deklarasi Variabel</h3>
    <pre><code class="language-php">&lt;?php
$txt = "Halo Code Learn!";
$x = 5;
$y = 10.5;

echo $txt;
echo "&lt;br&gt;";
echo $x + $y;
?&gt;</code></pre>
    
    <h3>Tipe Data Variabel</h3>
    <p>PHP mendukung beberapa tipe data:</p>
    <ul>
        <li><b>String</b>: <code>"Halo dunia"</code></li>
        <li><b>Integer</b>: <code>123</code></li>
        <li><b>Float</b>: <code>10.5</code></li>
        <li><b>Boolean</b>: <code>true</code> atau <code>false</code></li>
        <li><b>Array</b>: <code>["Apel", "Jeruk"]</code></li>
    </ul>
@endsection