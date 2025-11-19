@extends('parentcode')

@section('name')
    E-Shop
@endsection

@section('content')
    <div class="">
        <img src="/carousel/image1.jpeg" class="" />

        <div class="px-10 py-5 grid grid-cols-4 gap-6">
            <!-- Product Card -->
            @foreach ($products as $product)
                <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition duration-300">
                    <a href="{{route('product_details', $product->id)}}">
                        @if ($product->product_image)
                            <img src="{{asset('storage/' . $product->product_image)}}" alt="{{$product->product_name}}" class="w-full h-[300px] object-contain rounded-lg mb-4"/>
                        @else
                            N/A
                        @endif
                        <h3 class="text-xl font-semibold text-gray-800 line-clamp-1">{{$product->product_name}}</h3>
                        <p class="text-gray-600 text-xl font-semibold">₹ {{$product->deleted_price}}</p>
                        <p class="text-gray-600 mb-3"><del class="text-gray-500">₹ {{$product->product_price}}</del> <span
                                class="text-green-600">{{$discount = round((($product->deleted_price - $product->product_price) / $product->deleted_price) * 100)}}% off</span></p>
                        <button class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                            Add to Cart
                        </button>
                    </a>
                </div>
            @endforeach
        </div>

    </div>
@endsection
