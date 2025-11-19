<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('name')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-200">

    <header class="px-[10%] py-4 bg-gray-800 text-white fixed w-full z-50">
        <div class="flex items-center">
            <a href="{{route('adminDashboard')}}" class="text-2xl font-bold">E-Shop || Admin</a>
        </div>
    </header>

    <div class="flex pt-16">
        <aside class="w-72 bg-gray-800 text-white h-[92vh] flex flex-col fixed z-50">
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{route('adminDashboard')}}" class="block px-4 py-2 rounded hover:bg-gray-700">Dashboard</a>
                <a href="{{route('insert_product')}}" class="block px-4 py-2 rounded hover:bg-gray-700">Add Product</a>
                <a href="{{route('stock_product')}}" class="block px-4 py-2 rounded hover:bg-gray-700">Products</a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-700">Orders</a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-700">Users</a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-700">Reports</a>
            </nav>
            <div class="p-4 border-t border-gray-700">
                <a href="#" class="block px-4 py-2 bg-red-600 text-center rounded hover:bg-red-700">Logout</a>
            </div>
        </aside>
    
        <div class="ml-72 p-5 flex-1">
            @section('adminContent')
            @show
        </div>
    </div>

</body>

</html>
