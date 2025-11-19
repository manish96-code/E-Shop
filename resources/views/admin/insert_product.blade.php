@extends('admin.adminbase')

@section('name')
    Add Product || Admin
@endsection

@section('adminContent')
    <div class="flex justify-center items-center">
        <div class="bg-white p-8 rounded-lg shadow-lg w-6/12">
            <h2 class="text-2xl font-bold mb-6 text-center">Add New Product</h2>
            <form action="{{route('store_product')}}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="product_name" class="block text-gray-700">Product Name:</label>
                    <input type="text" id="product_name" name="product_name" value="{{old('product_name')}}"
                        class="w-full p-2 border border-gray-300 rounded mt-1">
                    @error('product_name')
                        <p class="text-red-500 text-sm">{{$message}}</p>
                    @enderror
                </div>
                <div>
                    <label for="product_description" class="block text-gray-700">Product Description:</label>
                    <textarea id="product_description" name="product_description" class="w-full p-2 border border-gray-300 rounded mt-1">{{old('product_description')}}</textarea>
                </div>
                <div>
                    <label for="product_category" class="block text-gray-700">Product Category:</label>
                    <select id="product_category" name="product_category"  value="{{old('product_category')}}"
                        class="w-full p-2 border border-gray-300 rounded mt-1">
                        <option value="" disabled selected>-- Select Category --</option>
                        <option value="mobile">Mobile</option>
                        <option value="laptop">Laptop</option>
                        <option value="tablet">Tablet</option>
                        <option value="accessories">Accessories</option>
                        <option value="smartwatch">Smartwatch</option>
                        <option value="tv">Television</option>
                        <option value="audio">Audio Devices</option>
                        <option value="fashion">Fashion</option>
                    </select>
                    @error('product_category')
                            <p class="text-red-500 text-sm">{{$message}}</p>
                    @enderror
                </div>

                <div>
                    <label for="deleted_price" class="block text-gray-700">Deleted Price:</label>
                    <input type="number" id="deleted_price" name="deleted_price" value="{{old('deleted_price')}}"
                        class="w-full p-2 border border-gray-300 rounded mt-1">
                    @error('deleted_price')
                            <p class="text-red-500 text-sm">{{$message}}</p>
                    @enderror    
                </div>
                <div>
                    <label for="product_price" class="block text-gray-700">Product Price:</label>
                    <input type="number" id="product_price" name="product_price" value="{{old('product_price')}}"
                        class="w-full p-2 border border-gray-300 rounded mt-1">
                    @error('product_price')
                        <p class="text-red-500 text-sm">{{$message}}</p>
                    @enderror
                </div>
                <div>
                    <label for="product_image" class="block text-gray-700">Product Image:</label>
                    <input type="file" id="product_image" name="product_image"
                        class="w-full p-2 border border-gray-300 rounded mt-1">
                    @error('product_image')
                        <p class="text-red-500 text-sm">{{$message}}</p>
                    @enderror
                </div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">Insert
                    Product</button>
                @session('success')
                    <div class="bg-blue-100 text-teal-700 border border-teal-300 rounded-lg px-4 py-2 mt-4 text-center">
                        {{ session('success') }}
                    </div>
                @endsession
            </form>
        </div>
    </div>
@endsection
