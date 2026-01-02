@extends('Layouts.app')
@section('content')
<div class="rounded-2xl">
    
    <div class="max-w-xl mx-auto mt-5 bg-gray-800 p-8 rounded-2xl shadow-2xl border border-gray-700">
        
        <header class="text-center mb-8">
            <h1 class="text-4xl font-extrabold text-white border-b-4 border-blue-500 pb-2 inline-block">
                ✨ Add New Product
            </h1>
        </header>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Product Name</label>
                <input type="text" id="name" name="name" placeholder="Enter product name"
                       class="w-full px-4 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white
                              focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out shadow-sm placeholder-gray-400">
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-gray-300 mb-1">Price ($)</label>
                <input type="number" id="price" name="price" placeholder="e.g., 99.99" step="0.01"
                       class="w-full px-4 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white
                              focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out shadow-sm placeholder-gray-400">
            </div>

            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-300 mb-1">Quantity</label>
                <input type="number" name="quantity" id="quantity" placeholder="e.g., 100" step="1"
                       class="w-full px-4 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white
                              focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out shadow-sm placeholder-gray-400">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Describe the product features and benefits"
                          class="w-full px-4 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white
                                 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out shadow-sm placeholder-gray-400"></textarea>
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-300 mb-1">Product Image</label>
                <input type="file" id="image" name="image"
                       class="w-full text-sm text-gray-300
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0
                              file:text-sm file:font-semibold
                              file:bg-blue-600 file:text-white
                              hover:file:bg-blue-700 cursor-pointer">
            </div>

            <div class="flex justify-end space-x-4 pt-4">
                <a href="{{ route('products.index') }}"
                   class="px-6 py-2 border border-gray-600 text-gray-300 font-semibold rounded-lg shadow-md bg-gray-700 hover:bg-gray-600 transition duration-150 ease-in-out">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 font-semibold rounded-lg shadow-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50 transition duration-150 ease-in-out">
                    💾 Save Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection