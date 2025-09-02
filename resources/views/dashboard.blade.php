<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Product Dashboard') }}
            </h2>
            <div class="text-sm text-gray-600 dark:text-gray-400">
                Total Products: {{ $products->total() }}
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <section class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 p-6 rounded-xl shadow-sm">
                <div class="mx-auto max-w-screen-xl">
                    <div class="bg-white dark:bg-gray-800 relative shadow-xl sm:rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
                        
                        {{-- 🔍 Enhanced Search & Add Section --}}
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 border-b border-gray-200 dark:border-gray-600">
                            <div class="flex flex-col md:flex-row items-center justify-between p-6 space-y-4 md:space-y-0">
                                <form class="flex items-center w-full md:w-1/2">
                                    <label for="simple-search" class="sr-only">Search Products</label>
                                    <div class="relative w-full">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <svg aria-hidden="true" class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <input type="text" id="simple-search" placeholder="Search products by name, category..."
                                            class="bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-xl block w-full pl-12 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                                    </div>
                                </form>

                                <a href="{{ route('products.create') }}" 
                                    class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 px-4 py-2 rounded-lg text-sm">
                                        <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                                        </svg>
                                        Add Product
                                    </a>
                                </div>
                        </div>  

                        {{-- 📋 Enhanced Products Table --}}
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="text-xs font-semibold text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-600">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 font-bold tracking-wider">Product Details</th>
                                        <th scope="col" class="px-6 py-4 font-bold tracking-wider">Category</th>
                                        <th scope="col" class="px-6 py-4 font-bold tracking-wider">Stock Status</th>
                                        <th scope="col" class="px-6 py-4 font-bold tracking-wider">Image</th>
                                        <th scope="col" class="px-6 py-4 font-bold tracking-wider text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($products as $product)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150">
                                            <td class="px-6 py-4">
                                                <div class="flex flex-col">
                                                    <span class="font-semibold text-gray-900 dark:text-white text-base">
                                                        {{ $product->nama_produk }}
                                                    </span>
                                                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                        ID: #{{ $product->id }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                    {{ $product->kategori }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center">
                                                    @if($product->stok > 10)
                                                        <div class="flex items-center">
                                                            <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                                                            <span class="text-green-700 dark:text-green-400 font-medium">{{ $product->stok }} in stock</span>
                                                        </div>
                                                    @elseif($product->stok > 0)
                                                        <div class="flex items-center">
                                                            <div class="w-2 h-2 bg-yellow-400 rounded-full mr-2"></div>
                                                            <span class="text-yellow-700 dark:text-yellow-400 font-medium">{{ $product->stok }} low stock</span>
                                                        </div>
                                                    @else
                                                        <div class="flex items-center">
                                                            <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                                                            <span class="text-red-700 dark:text-red-400 font-medium">Out of stock</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                @if ($product->gambar)
                                                    <div class="relative group">
                                                        <img src="{{ asset('storage/' . $product->gambar) }}" 
                                                             alt="{{ $product->nama_produk }}" 
                                                             class="h-16 w-16 object-cover rounded-xl shadow-md group-hover:shadow-lg transition-shadow duration-200 border-2 border-gray-200 dark:border-gray-600">
                                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 rounded-xl transition-all duration-200"></div>
                                                    </div>
                                                @else
                                                    <div class="h-16 w-16 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-600">
                                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center justify-center space-x-3">
                                                    {{-- Enhanced Edit Button --}}
                                                    <a href="{{ route('products.edit', $product->id) }}" 
                                                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r bg-primary-500 from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 focus:ring-2 focus:ring-blue-400 focus:ring-offset-1 transform hover:-translate-y-0.5 transition-all duration-200 shadow-md hover:shadow-lg">
                                                        <svg xmlns="http://www.w3.org/2000/svg" 
                                                             class="w-4 h-4 mr-1.5" 
                                                             fill="none" 
                                                             viewBox="0 0 24 24" 
                                                             stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z" />
                                                        </svg>
                                                        Edit
                                                    </a>

                                                    {{-- Enhanced Delete Button --}}
                                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" 
                                                          onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" 
                                                                class="inline-flex items-center px-4 py-2 text-sm font-medium bg-red-500 text-white bg-gradient-to-r from-red-500 to-red-600 rounded-lg hover:from-red-600 hover:to-red-700 focus:ring-2 focus:ring-red-400 focus:ring-offset-1 transform hover:-translate-y-0.5 transition-all duration-200 shadow-md hover:shadow-lg">
                                                            <svg xmlns="http://www.w3.org/2000/svg" 
                                                                 class="w-4 h-4 mr-1.5" 
                                                                 fill="none" 
                                                                 viewBox="0 0 24 24" 
                                                                 stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4" />
                                                            </svg>
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- 📌 Enhanced Pagination --}}
                        <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600">
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-600 dark:text-gray-400">
                                    Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results
                                </div>
                                <div class="pagination-wrapper">
                                    {{ $products->links() }}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- Added custom styles for enhanced visual appeal --}}
    <style>
        .pagination-wrapper .pagination {
            @apply flex items-center space-x-1;
        }
        
        .pagination-wrapper .pagination a,
        .pagination-wrapper .pagination span {
            @apply px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200;
        }
        
        .pagination-wrapper .pagination a {
            @apply text-gray-600 bg-white border border-gray-300 hover:bg-gray-50 hover:text-gray-800 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white;
        }
        
        .pagination-wrapper .pagination .active span {
            @apply text-white bg-blue-600 border-blue-600;
        }
    </style>
</x-app-layout>
