<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('name')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <header class="px-[10%] py-4 bg-gray-800 text-white">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <a href="{{route('home')}}" class="text-2xl font-bold">E-Shop</a>
                <div>
                    <input type="search" placeholder="Search..." class="p-2 text-black rounded w-[500px]">
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Search</button>
                </div>
            </div>
            <nav class="space-x-4">
                <a href="{{route('home')}}" class="hover:underline">Home</a>
                <a href="#" class="hover:underline">Cart</a>
                <a href="#" class="hover:underline">My Profile</a>
            </nav>
        </div>
    </header>

    @section('content')
    @show

</body>

</html>
