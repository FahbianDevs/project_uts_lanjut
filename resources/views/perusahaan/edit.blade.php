@extends('layouts.app')

@section('title', 'Edit Perusahaan')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md max-w-2xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Edit Perusahaan</h2>

    <form action="{{ route('perusahaan.update', $perusahaan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nama" class="block text-gray-700 font-semibold mb-2">Nama Perusahaan</label>
            <input type="text" id="nama" name="nama" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') border-red-500 @enderror" value="{{ old('nama', $perusahaan->nama) }}" placeholder="Masukkan nama perusahaan">
            @error('nama')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="alamat" class="block text-gray-700 font-semibold mb-2">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alamat') border-red-500 @enderror" placeholder="Masukkan alamat perusahaan">{{ old('alamat', $perusahaan->alamat) }}</textarea>
            @error('alamat')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="kontak" class="block text-gray-700 font-semibold mb-2">Kontak (Telepon)</label>
            <input type="text" id="kontak" name="kontak" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kontak') border-red-500 @enderror" value="{{ old('kontak', $perusahaan->kontak) }}" placeholder="Masukkan nomor telepon">
            @error('kontak')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="pic_name" class="block text-gray-700 font-semibold mb-2">Nama PIC (Person In Charge)</label>
            <input type="text" id="pic_name" name="pic_name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('pic_name') border-red-500 @enderror" value="{{ old('pic_name', $perusahaan->pic_name) }}" placeholder="Masukkan nama PIC">
            @error('pic_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="pic_email" class="block text-gray-700 font-semibold mb-2">Email PIC</label>
            <input type="email" id="pic_email" name="pic_email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('pic_email') border-red-500 @enderror" value="{{ old('pic_email', $perusahaan->pic_email) }}" placeholder="Masukkan email PIC">
            @error('pic_email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="pic_phone" class="block text-gray-700 font-semibold mb-2">Nomor Telepon PIC</label>
            <input type="text" id="pic_phone" name="pic_phone" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('pic_phone') border-red-500 @enderror" value="{{ old('pic_phone', $perusahaan->pic_phone) }}" placeholder="Masukkan nomor telepon PIC">
            @error('pic_phone')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Update
            </button>
            <a href="{{ route('perusahaan.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
