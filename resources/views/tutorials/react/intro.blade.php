@extends('layouts.main')

@section('title', 'Belajar React')

@section('content')
    <h1>Belajar React</h1>
    <p>React (sering disebut React.js atau ReactJS) adalah library JavaScript front-end untuk membangun antarmuka pengguna (UI) atau komponen UI.</p>
    <p>React dibuat oleh Facebook dan menjadi salah satu library paling populer untuk membangun aplikasi *Single Page Application* (SPA).</p>
    <hr>

    <h2>Fitur Utama React</h2>
    <ul>
        <li><b>Komponen:</b> Membangun UI yang terenkapsulasi yang mengelola statusnya sendiri, lalu menyusunnya untuk membuat UI yang kompleks.</li>
        <li><b>Virtual DOM:</b> React menyimpan representasi UI di memori (Virtual DOM) dan hanya memperbarui DOM asli jika diperlukan, membuatnya sangat cepat.</li>
        <li><b>JSX (JavaScript XML):</b> Ekstensi sintaks untuk JavaScript yang memungkinkan Anda menulis struktur mirip HTML di dalam kode JavaScript Anda.</li>
    </ul>

    <h3>Contoh Komponen React (JSX)</h3>
    <p>Ini adalah contoh komponen fungsional sederhana di React.</p>

    <pre><code class="language-jsx">import React from 'react';

function Welcome(props) {
  return <h1>Halo, {props.name}</h1>;
}

// Cara menggunakannya:
// const element = <Welcome name="Budi" />;
</code></pre>
@endsection