@extends('parentcode')

@section('name')
    E-Shop || Product View
@endsection

@php
    $discount = round((($items->deleted_price - $items->product_price) / $items->deleted_price) * 100);
@endphp
@section('content')
    <div class="px-[10%] py-12">
        <div class="flex bg-white rounded-2xl shadow-lg border overflow-hidden">

            <div class="md:w-1/2 p-6 flex items-center justify-center bg-gray-50">
                @if ($items->product_image)
                    <img src="{{ asset('storage/' . $items->product_image) }}" alt="{{ $items->product_name }}"
                        class="w-full h-[400px] object-contain rounded-lg" />
                @else
                    <div class="w-full h-[400px] flex items-center justify-center bg-gray-200 rounded-lg">
                        <span class="text-gray-500 text-lg">Image not available</span>
                    </div>
                @endif
            </div>

            <div class="md:w-1/2 p-6 flex flex-col justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $items->product_name }}</h1>

                    <p class="text-gray-600 mb-6">{{ $items->product_description }}</p>

                    <div class="mb-6">
                        <span class="text-2xl font-semibold text-indigo-600">₹ {{ $items->product_price }}</span>
                        <del class="text-gray-500 ml-3">₹ {{ $items->deleted_price }}</del>
                        <span class="text-green-600 ml-2">{{ $discount }}% off</span>
                    </div>
                </div>

                <button
                    class="bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition w-full md:w-auto px-10">
                    Add to Cart
                </button>
            </div>
        </div>

        @if ($products->count())
        <div class="mt-12 bg-slate-200 rounded-xl shadow p-6">

            <h2 class="text-2xl font-semibold mb-3">See more products</h2>
            <div class="flex flex-nowrap gap-4 overflow-x-scroll scrollbar-hide" id="product-scroll">
                @foreach ($products as $product)
                    <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition duration-300 w-60 flex-shrink-0">
                        <a href="{{ route('product_details', $product->id) }}">
                            @if ($product->product_image)
                                <img src="{{ asset('storage/' . $product->product_image) }}"
                                    alt="{{ $product->product_name }}"
                                    class="h-48 object-contain rounded-lg mb-4 mx-auto" />
                            @else
                                N/A
                            @endif
                            <h3 class="text-xl font-semibold text-gray-800 line-clamp-1">{{ $product->product_name }}</h3>
                            <p class="text-gray-600 text-xl font-semibold">₹ {{ $product->deleted_price }}</p>
                            <p class="text-gray-600 mb-3"><del class="text-gray-500">₹ {{ $product->product_price }}</del>
                                <span
                                    class="text-green-600">{{ $discount = round((($product->deleted_price - $product->product_price) / $product->deleted_price) * 100) }}%
                                    off</span>
                            </p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
@endsection



<style>
    /* hide scrollbar */
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari, Opera */
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        /* IE and Edge */
        scrollbar-width: none;
        /* Firefox */
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const scrollContainer = document.getElementById("product-scroll");
        let scrollAmount = 0;
        let scrollStep = 1;
        let autoScrollInterval;

        function autoScroll() {
            scrollAmount += scrollStep;
            if (scrollAmount >= scrollContainer.scrollWidth - scrollContainer.clientWidth) {
                scrollAmount = 0;
            }
            scrollContainer.scrollTo({
                left: scrollAmount,
                behavior: "smooth"
            });
        }

        function startScrolling() {
            autoScrollInterval = setInterval(autoScroll, 30);
        }

        function stopScrolling() {
            clearInterval(autoScrollInterval);
        }

        // Start auto-scroll
        startScrolling();

        // Stop on hover
        scrollContainer.addEventListener("mouseenter", stopScrolling);

        // Resume on mouse leave
        scrollContainer.addEventListener("mouseleave", startScrolling);
    });
</script>
