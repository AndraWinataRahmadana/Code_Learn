@extends('layouts.main')
@section('title', 'Tipe Data Python')
@section('content')
    <h1>Tipe Data Python</h1>
    <p>Variabel dapat menyimpan data dari tipe yang berbeda, dan tipe yang berbeda dapat melakukan hal yang berbeda.</p>
    <p>Python memiliki tipe data bawaan berikut secara default:</p>
    <ul>
        <li>Tipe Teks: <code>str</code></li>
        <li>Tipe Angka: <code>int</code>, <code>float</code>, <code>complex</code></li>
        <li>Tipe Urutan: <code>list</code>, <code>tuple</code>, <code>range</code></li>
        <li>Tipe Mapping: <code>dict</code></li>
        <li>Tipe Set: <code>set</code>, <code>frozenset</code></li>
        <li>Tipe Boolean: <code>bool</code></li>
    </ul>
    <hr>

    <h3>Contoh Paling Umum</h3>
    <pre><code class="language-python">x = "Halo Dunia"          # str
x = 20                    # int
x = 20.5                  # float
x = True                  # bool
x = ["apel", "jeruk"]     # list (bisa diubah)
x = ("apel", "jeruk")     # tuple (tidak bisa diubah)
x = {"nama": "Budi", "umur": 30} # dict (dictionary)
</code></pre>

    <h3>Mendapatkan Tipe Data</h3>
    <p>Anda bisa menggunakan fungsi <code>type()</code> untuk mengetahui tipe data dari sebuah variabel.</p>
    <pre><code class="language-python">x = 5
y = "John"
print(type(x))
print(type(y))

# Output:
# <class 'int'>
# <class 'str'>
</code></pre>
@endsection