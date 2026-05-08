@extends('layouts.app')

@section('title', 'Daftar Perusahaan')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Daftar Perusahaan</h2>
        <a href="{{ route('perusahaan.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Perusahaan
        </a>
    </div>

    @if ($perusahaan->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border px-4 py-2 text-left">No</th>
                        <th class="border px-4 py-2 text-left">Nama Perusahaan</th>
                        <th class="border px-4 py-2 text-left">Alamat</th>
                        <th class="border px-4 py-2 text-left">PIC</th>
                        <th class="border px-4 py-2 text-left">Email</th>
                        <th class="border px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perusahaan as $key => $p)
                        <tr class="hover:bg-gray-100">
                            <td class="border px-4 py-2">{{ ($perusahaan->currentPage() - 1) * $perusahaan->perPage() + $loop->iteration }}</td>
                            <td class="border px-4 py-2 font-semibold">{{ $p->nama }}</td>
                            <td class="border px-4 py-2">{{ Str::limit($p->alamat, 40) }}</td>
                            <td class="border px-4 py-2">{{ $p->pic_name }}</td>
                            <td class="border px-4 py-2">{{ $p->pic_email }}</td>
                            <td class="border px-4 py-2">
                                <div class="flex gap-2">
                                    <a href="{{ route('perusahaan.show', $p->id) }}" class="text-blue-600 hover:underline text-sm">Lihat</a>
                                    <a href="{{ route('perusahaan.edit', $p->id) }}" class="text-yellow-600 hover:underline text-sm">Edit</a>
                                    <form action="{{ route('perusahaan.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $perusahaan->links() }}
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Belum ada data perusahaan. <a href="{{ route('perusahaan.create') }}" class="text-blue-600 hover:underline">Tambah sekarang</a></p>
    @endif
</div>
@endsection
