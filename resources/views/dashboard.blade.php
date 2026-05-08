@extends('layouts.app')

@section('title', 'Dashboard - Sistem Pengelolaan Magang')

@section('content')
<div class="min-h-screen bg-white">
    <div class="container mx-auto px-4 py-16">
        <!-- Title -->
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Sistem Pengelolaan Magang</h1>
        <p class="text-gray-600 mb-12">Platform untuk Manajemen Program Magang</p>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-16">
            <div>
                <p class="text-gray-600 text-sm mb-2">Perusahaan</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['perusahaan'] }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm mb-2">Magang</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['magang'] }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm mb-2">Users</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['users'] }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm mb-2">Dokumen</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['dokumen'] }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
