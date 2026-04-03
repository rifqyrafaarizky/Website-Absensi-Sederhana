@extends('layouts.app')

@section('title', 'Detail Absensi')

@section('content')
<div class="min-h-[70vh] flex flex-col justify-center items-center">
    <div class="bg-white shadow-xl rounded-2xl p-6 w-full max-w-2xl">
        <h1 class="text-3xl font-bold mb-6 text-center">Detail Absensi</h1>

        @isset($absen)
            <div class="space-y-4">
                <div class="p-4 bg-gray-50 rounded-lg shadow-sm">
                    <p class="text-gray-700"><span class="font-semibold">Nama:</span> {{ $absen->nama }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg shadow-sm">
                    <p class="text-gray-700"><span class="font-semibold">Keterangan:</span> {{ $absen->keterangan }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg shadow-sm">
                    <p class="text-gray-700"><span class="font-semibold">Tanggal:</span> {{ $absen->waktu }}</p>
                </div>
            </div>
        @else
            <p class="text-center text-gray-500">Tidak ada data untuk ditampilkan.</p>
        @endisset

        <div class="mt-6 text-center">
            <a href="{{ route('main.index') }}"
               class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow">
               Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection