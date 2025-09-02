<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white">
            Tambah Products
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-16">
        <div class="bg-white/10 backdrop-blur-xl border border-white/20 shadow-2xl rounded-2xl p-8">
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                {{-- Nama Produk --}}
                <div>
                    <label class="block text-sm font-semibold text-white mb-1">Nama Produk</label>
                    <input type="text" name="nama_produk"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 shadow-sm">
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-semibold text-white mb-1">Kategori</label>
                    <input type="text" name="kategori"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 shadow-sm">
                </div>

                {{-- Stok --}}
                <div>
                    <label class="block text-sm font-semibold text-white mb-1">Stok</label>
                    <input type="number" name="stok"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 shadow-sm">
                </div>

                {{-- Gambar --}}
                <div>
                    <label class="block text-sm font-semibold text-white mb-1">Foto Produk</label>
                    <input type="file" name="gambar"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 bg-white file:bg-green-500 file:text-white hover:file:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 shadow-sm">
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('products.index') }}" 
                       class="px-5 py-2 rounded-xl bg-white text-black hover:bg-gray-300 transition">
                       Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 rounded-xl bg-black bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold shadow-lg hover:scale-105 hover:shadow-green-400/50 transition">
                            Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
