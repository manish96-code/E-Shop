@extends('admin.adminbase')

@section('name')
    Add Product || Admin
@endsection

@section('adminContent')
    <div class="px-20 py-10">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="border border-slate-500 px-3 py-2">Id</th>
                    <th class="border border-slate-500 px-3 py-2">Product Name</th>
                    <th class="border border-slate-500 px-3 py-2">Description</th>
                    <th class="border border-slate-500 px-3 py-2">Price</th>
                    <th class="border border-slate-500 px-3 py-2">Image</th>
                    <th class="border border-slate-500 px-3 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stockProduct as $product)
                    <tr>
                        <td class="border border-slate-500 px-3 py-2">{{ $product->id }}</td>
                        <td class="border border-slate-500 px-3 py-2">
                            {{ \Illuminate\Support\Str::limit($product->product_name, 20, '...') }}</td>
                        <td class="border border-slate-500 px-3 py-2">
                            {{ \Illuminate\Support\Str::limit($product->product_description, 20, '...') }}</td>
                        <td class="border border-slate-500 px-3 py-2">{{ $product->product_price }}</td>
                        <td class="border border-slate-500 px-3 py-2">
                            @if ($product->product_image)
                                <img src="{{ asset('storage/' . $product->product_image) }}" alt=""
                                    class="w-20 h-20 object-cover mx-auto">
                            @else
                                N/A
                            @endif
                        </td>
                        <td class="border border-slate-500 px-3 py-2">
                            
                            <div class="space-x-3 flex">
                                <form action="{{route('delete_product', $product->id)}}" method="post" class="flex-1">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 w-full rounded transition">Delete</button>
                                </form>

                                <a href="" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 flex-1 text-center rounded transition">Edit</a>

                                <a href="{{route('product_view', $product->id)}}" class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 flex-1 text-center rounded transition">View</a>
                            </div>
                        </td>

                    </tr>
                    {{-- <p>{{ storage_path('app/public/' . $product->image) }}</p> --}}
                @endforeach
            </tbody>
        </table>
        @session('msgDelete')
            <div class="bg-red-100 text-red-700 border border-red-300 rounded-lg px-4 py-2 mt-4 text-center">
                {{ session('msgDelete') }}
            </div>
        @endsession
    </div>
@endsection
