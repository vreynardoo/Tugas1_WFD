@extends('layout')

@section('title', 'Home')

@section('content')
    <div class="text-center">
        <h1 class="text-3xl font-bold">Selamat Datang di New Balance</h1>
        <p class="mt-4">Temukan koleksi sepatu terbaik dengan kualitas premium.</p>
        <a href="{{ route('katalog') }}"
            class="mt-6 inline-block bg-blue-500 hover:bg-blue-400 text-white px-6 py-2 rounded">Lihat Katalog</a>
    </div>
@endsection
