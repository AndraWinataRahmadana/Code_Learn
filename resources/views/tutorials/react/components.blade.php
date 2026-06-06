@extends('layouts.main')
@section('title', 'Komponen React')
@section('content')
    <h1>Komponen React</h1>
    <p>Komponen adalah inti dari React. Komponen adalah blok bangunan independen yang dapat digunakan kembali (reusable) yang membentuk UI Anda.</p>
    <p>Anggap saja komponen seperti fungsi JavaScript. Mereka menerima input (disebut "props") dan mengembalikan elemen React.</p>
    <hr>

    <h3>1. Komponen Fungsional (Functional Component)</h3>
    <p>Ini adalah cara paling umum dan modern untuk membuat komponen di React. Ini hanyalah sebuah fungsi JavaScript biasa.</p>
    <pre><code class="language-jsx">// Ini adalah komponen fungsional
function Welcome(props) {
  return <h1>Halo, {props.name}</h1>;
}

// Cara menggunakannya di dalam JSX:
// <Welcome name="Budi" />
</code></pre>

    <h3>2. Komponen Kelas (Class Component)</h3>
    <p>Ini adalah cara lama, menggunakan Class ES6. Anda mungkin masih menemuinya di proyek lama.</p>
    <pre><code class="language-jsx">import React from 'react';

class Welcome extends React.Component {
  render() {
    return <h1>Halo, {this.props.name}</h1>;
  }
}
</code></pre>
@endsection