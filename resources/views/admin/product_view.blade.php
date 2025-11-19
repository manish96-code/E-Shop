@extends('admin.adminbase')

@section('name')
    Product View || Admin
@endsection

@php
    $discount = round((($productView->deleted_price - $productView->product_price) / $productView->deleted_price) * 100);
@endphp

@section('adminContent')

    <div>
        <div class="flex flex-col md:flex-row bg-white rounded-2xl shadow-lg border overflow-hidden">
        
            <div class="w-1/2 p-6 flex items-center justify-center bg-gray-50">
                @if ($productView->product_image)
                    <img src="{{ asset('storage/' . $productView->product_image) }}" 
                     alt="{{ $productView->product_name }}" 
                     class="w-full h-[400px] object-contain rounded-lg"/>
                @else
                    <div class="w-full h-[400px] flex items-center justify-center bg-gray-200 rounded-lg">
                        <span class="text-gray-500 text-lg">Image not available</span>
                    </div>
                @endif
            </div>

            <div class="w-1/2 p-6 flex flex-col justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{$productView->product_name}}</h1>

                    <p class="text-gray-600 mb-6">{{$productView->product_description}}</p>

                    <div class="mb-6">
                        <span class="text-2xl font-semibold text-indigo-600">₹ {{$productView->product_price}}</span>
                            <del class="text-gray-500 ml-3">₹ {{$productView->deleted_price}}</del>
                            <span class="text-green-600 ml-2">{{$discount}}% off</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
    
@endsection