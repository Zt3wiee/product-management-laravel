@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto p-4 sm:p-6 lg:p-8 bg-gray-900 min-h-screen text-gray-100">
    
    <header class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold text-white">
            📦 Product Catalog
        </h1>
        <a href="{{ route('products.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-lg transition duration-150 ease-in-out">
            ➕ Add New Product
        </a>
    </header>

    @if(count($products) > 0)
    <div class="overflow-x-auto shadow-2xl rounded-lg border border-gray-700">
        <table class="min-w-full divide-y divide-gray-700">
            
            <thead class="bg-gray-800">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Image</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Price</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-gray-900 divide-y divide-gray-700">
                @foreach($products as $product)
                <tr class="hover:bg-gray-800 transition duration-100 ease-in-out">
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($product->image)
                            {{-- <img src="{{ $product->image }}" alt="Product Image" 
                                 class="h-14 w-14 object-cover rounded-md shadow-lg border border-gray-700"> --}}

                             @if(Str::startsWith($product->image, ['http://', 'https://']))
                                    <!-- External (Pinterest) image -->
                                    <img src="{{ $product->image }}" 
                                        class="h-14 w-14 object-cover rounded-md shadow-lg border border-gray-700">
                            @else
                                <!-- Local Laravel uploaded image -->
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                    class="h-14 w-14 object-cover rounded-md shadow-lg border border-gray-700">
                            @endif
                        @else
                            <div class="h-14 w-14 bg-gray-800 rounded-md flex items-center justify-center text-gray-400 text-xs border border-gray-700">No Image</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $product->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-green-400">${{ number_format($product->price, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-center space-x-3">
                            <a href="{{ route('products.edit', $product->id) }}" 
                               class="text-yellow-400 hover:text-yellow-300 bg-gray-700 hover:bg-gray-600 p-2 rounded-full transition duration-150 ease-in-out" 
                               title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </a>

                            <form method="POST" action="{{ route('products.destroy', $product->id) }}" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-400 hover:text-red-300 bg-gray-700 hover:bg-gray-600 p-2 rounded-full transition duration-150 ease-in-out" 
                                        title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-center text-gray-400 py-10 border border-gray-700 rounded-lg bg-gray-800">
        No products found. Click "Add New Product" to get started!
    </p>
    @endif
</div>
@endsection