@extends('layout')

@section('title', $sepatu['nama'])

@section('content')
    <div class="max-w-lg mx-auto bg-white p-6 shadow rounded">
        <img src="{{ asset('images/' . $sepatu['gambar']) }}" class="w-full h-64 object-cover">
        <h1 class="text-2xl font-bold mt-4">{{ $sepatu['nama'] }}</h1>
        <p class="text-gray-500 mt-2">{{ $sepatu['harga'] }}</p>
        <p class="mt-4">{{ $sepatu['deskripsi'] }}</p>
        <a href="{{ route('katalog') }}"
            class="mt-4 inline-block bg-gray-500 hover:bg-gray-400 text-white px-4 py-2 rounded">Kembali</a>
    </div>
@endsection
