@extends('layouts.app')

@section('title', 'Detail Perusahaan')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md max-w-2xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Detail Perusahaan</h2>

    <div class="grid grid-cols-2 gap-4 mb-6">
        <div>
            <p class="text-gray-600 text-sm font-semibold">Nama Perusahaan</p>
            <p class="text-gray-800 text-lg font-bold">{{ $perusahaan->nama }}</p>
        </div>
        <div>
            <p class="text-gray-600 text-sm font-semibold">Kontak</p>
            <p class="text-gray-800">{{ $perusahaan->kontak }}</p>
        </div>
    </div>

    <div class="mb-6">
        <p class="text-gray-600 text-sm font-semibold">Alamat</p>
        <p class="text-gray-800">{{ $perusahaan->alamat }}</p>
    </div>

    <div class="border-t pt-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi PIC (Person In Charge)</h3>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 text-sm font-semibold">Nama</p>
                <p class="text-gray-800">{{ $perusahaan->pic_name }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm font-semibold">Email</p>
                <p class="text-gray-800">{{ $perusahaan->pic_email }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm font-semibold">Nomor Telepon</p>
                <p class="text-gray-800">{{ $perusahaan->pic_phone }}</p>
            </div>
        </div>
    </div>

    <div class="border-t mt-6 pt-6">
        <p class="text-gray-600 text-xs mb-4">
            <strong>Dibuat:</strong> {{ $perusahaan->created_at->format('d M Y, H:i') }} |
            <strong>Diperbarui:</strong> {{ $perusahaan->updated_at->format('d M Y, H:i') }}
        </p>
    </div>

    <div class="flex gap-3 mt-6">
        <a href="{{ route('perusahaan.edit', $perusahaan->id) }}" class="bg-yellow-600 text-white px-6 py-2 rounded hover:bg-yellow-700">
            Edit
        </a>
        <form action="{{ route('perusahaan.destroy', $perusahaan->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700">
                Hapus
            </button>
        </form>
        <a href="{{ route('perusahaan.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
            Kembali
        </a>
    </div>
</div>
@endsection
