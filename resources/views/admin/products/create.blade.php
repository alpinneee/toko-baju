@extends('layouts.admin')

@section('title', 'Tambah Produk Baru')
@section('header', 'Tambah Produk Baru')

@section('content')
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Tambah Produk Baru</h2>
        
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">Harga Produk</label>
                <input type="number" name="price" id="price" value="{{ old('price') }}" required 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" required 
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gambar 1</label>
                <input type="file" name="image1" required class="mt-1 block w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gambar 2</label>
                <input type="file" name="image2" required class="mt-1 block w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gambar 3</label>
                <input type="file" name="image3" required class="mt-1 block w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gambar 4</label>
                <input type="file" name="image4" required class="mt-1 block w-full">
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Tambah Produk
                </button>
            </div>
        </form>
 
@endsection