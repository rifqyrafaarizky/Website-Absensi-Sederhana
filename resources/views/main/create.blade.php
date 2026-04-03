@extends('layouts.app')

@section('title', 'Tambah Absensi')

@section('content')
<div class="min-h-[70vh] flex flex-col justify-center max-w-2xl mx-auto">
    
    <form action="{{ route('main.store') }}" method="POST" class="bg-white shadow-xl rounded-2xl p-6 space-y-6">
        @csrf
        <h1 class="text-3xl font-bold mb-6 text-center">Tambah Absensi</h1>
        <input type="text" name="namaPengguna" placeholder="Nama" class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        <input type="text" name="keteranganPengguna" placeholder="Keterangan" class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        <input type="date" name="waktuPengguna" class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>

        <div class="flex justify-between mt-6">
            <a href="{{ route('main.index') }}" 
               class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg shadow">
                Kembali
            </a>
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg shadow">
                Tambah Data
            </button>
        </div>
    </form>
</div>
@endsection