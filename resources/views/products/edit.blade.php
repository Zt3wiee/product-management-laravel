@extends('layouts.app')

@section('content')
{{-- class="bg-gray-900 min-h-screen p-4 sm:p-6 lg:p-8 rounded-2xl" --}}
<div>  

    <div class="max-w-xl mx-auto mt-5 bg-gray-800 p-4 rounded-2xl shadow-2xl border border-gray-700">

        <header class="text-center mb-8">
            <h1 class="text-4xl font-extrabold text-white border-b-4 border-yellow-500 pb-2 inline-block">
                ✏️ Edit Product: {{ $product->name }}
            </h1>
        </header>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Product Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                       class="w-full px-4 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white
                              focus:ring-yellow-500 focus:border-yellow-500 transition duration-150 ease-in-out shadow-sm placeholder-gray-400">
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-gray-300 mb-1">Price ($)</label>
                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01"
                       class="w-full px-4 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white
                              focus:ring-yellow-500 focus:border-yellow-500 transition duration-150 ease-in-out shadow-sm placeholder-gray-400">
            </div>

            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-300 mb-1">Quantity</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $product->quantity ?? '') }}" step="1"
                       class="w-full px-4 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white
                              focus:ring-yellow-500 focus:border-yellow-500 transition duration-150 ease-in-out shadow-sm placeholder-gray-400">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white
                                 focus:ring-yellow-500 focus:border-yellow-500 transition duration-150 ease-in-out shadow-sm placeholder-gray-400">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-300 mb-1">Current Image</label>
                <div class="flex items-center space-x-4 mb-3">
                    @if($product->image)
                        {{-- <img src="{{ asset('storage/'.$product->image) }}" alt="Current Product Image" class="h-16 w-16 object-cover rounded-md shadow-lg border border-gray-700"> --}}
                        @if(Str::startsWith($product->image, ['http://', 'https://']))
                            <!-- External (Pinterest) image -->
                            <img src="{{ $product->image }}" 
                                class="h-16 w-16 object-cover rounded-md shadow-lg border border-gray-700">
                         @else
                            <!-- Local Laravel uploaded image -->
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                class="h-16 w-16 object-cover rounded-md shadow-lg border border-gray-700">
                                @endif       
                    @else
                        <div class="h-16 w-16 bg-gray-700 rounded-md flex items-center justify-center text-gray-400 text-xs border border-gray-700">No Image</div>
                    @endif
                </div>

                <label for="image" class="block text-sm font-medium text-gray-300 mb-1">Change Image</label>
                <input type="file" id="image" name="image"
                       class="w-full text-sm text-gray-300
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0
                              file:text-sm file:font-semibold
                              file:bg-yellow-600 file:text-white
                              hover:file:bg-yellow-700 cursor-pointer">
            </div>

            <div class="flex justify-end space-x-4 pt-4">
                <a href="{{ route('products.index') }}"
                   class="px-6 py-2 border border-gray-600 text-gray-300 font-semibold rounded-lg shadow-md bg-gray-700 hover:bg-gray-600 transition duration-150 ease-in-out">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-yellow-600 text-white px-6 py-2 font-semibold rounded-lg shadow-lg hover:bg-yellow-700 focus:ring-4 focus:ring-yellow-500 focus:ring-opacity-50 transition duration-150 ease-in-out">
                    🔄 Update Product
                </button>   
            </div>
        </form>
    </div>
</div>
@endsection