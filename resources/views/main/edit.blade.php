@extends('layouts.app')

@section('title', 'Edit Absensi')

@section('content')
<div class="min-h-[70vh] flex flex-col justify-center max-w-2xl mx-auto">
    
    <form action="{{ route('main.update', $absensi->id) }}" method="POST" class="bg-white shadow-xl rounded-2xl p-6 space-y-6">
        @csrf
        @method('PUT')
        
        <h1 class="text-3xl font-bold mb-6 text-center">Edit Absensi</h1>
        <div>
            <label class="block mb-1 font-medium">Nama Pengguna</label>
            <input type="text" name="namaPengguna"
                   value="{{ old('namaPengguna', $absensi->nama) }}" required
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
            <label class="block mb-1 font-medium">Keterangan</label>
            <input type="text" name="keteranganPengguna"
                   value="{{ old('keteranganPengguna', $absensi->keterangan) }}" required
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
            <label class="block mb-1 font-medium">Tanggal</label>
            <input type="date" name="waktuPengguna"
                   value="{{ old('waktuPengguna', $absensi->waktu) }}" required
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <div class="flex justify-between mt-4">
            <a href="{{ route('main.index') }}"
               class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg shadow">
               Kembali
            </a>

            <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow">
                Update
            </button>
        </div>
    </form>
</div>
@endsection