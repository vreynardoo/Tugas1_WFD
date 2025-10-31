<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <nav class="bg-white shadow-md p-4 flex justify-between">
        <a href="{{ route('home') }}" class="text-lg font-bold">New Balance</a>
        <div>
            <a href="{{ route('home') }}" class="px-3">Home</a>
            <a href="{{ route('katalog') }}" class="px-3">Katalog</a>
        </div>
    </nav>
    <div class="container mx-auto p-6">
        @yield('content')
    </div>
</body>

</html>
