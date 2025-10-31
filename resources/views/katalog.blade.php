@extends('layout')

@section('title', 'Katalog Sepatu')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Katalog Sepatu</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach ($sepatu as $s)
            <div class="bg-white p-4 shadow rounded">
                <img src="{{ asset('images/' . $s['gambar']) }}" class="w-full h-40 object-cover">
                <h2 class="text-lg font-bold mt-2">{{ $s['nama'] }}</h2>
                <p class="text-gray-500">{{ $s['harga'] }}</p>
                <a href="{{ route('detail', $s['id']) }}"
                    class="mt-2 inline-block bg-blue-500 hover:bg-blue-400 text-white px-4 py-2 rounded">Detail</a>
            </div>
        @endforeach
    </div>
@endsection
