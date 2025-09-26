@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('header', 'Detail Pesan')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="p-6">
        <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-900">Informasi Pengirim</h3>
            <div class="mt-2 grid grid-cols-3 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-500">Nama</p>
                    <p class="mt-1">{{ $message->nama }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Email</p>
                    <p class="mt-1">{{ $message->email }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Subjek</p>
                    <p class="mt-1">{{ $message->subject }}</p>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-medium text-gray-900">Isi Pesan</h3>
            <div class="mt-2 prose max-w-none">
                <p>{{ $message->pesan }}</p>
            </div>
        </div>

        <div class="mt-6 flex justify-between items-center">
            <div class="text-sm text-gray-500">
                Diterima: {{ $message->created_at->format('d M Y H:i') }}
            </div>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700"
                        onclick="return confirm('Yakin ingin menghapus pesan ini?')">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection 