@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-[70vh] flex flex-col justify-center items-center">
    <div class="bg-white shadow-xl rounded-2xl p-6 w-full max-w-5xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">DATA ABSENSI</h1>
            <a href="{{ route('main.create') }}"
               class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow">
               + Tambah Absen
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">No</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Keterangan</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($Absen as $absen)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3">{{ $loop->iteration }}</td>
                            <td class="p-3">{{ $absen->nama }}</td>
                            <td class="p-3">{{ $absen->keterangan }}</td>
                            <td class="p-3">{{ $absen->waktu }}</td>
                            <td class="p-3 text-center space-x-2">
                                <a href="{{ route('main.show', $absen->id) }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg">
                                   Detail
                                </a>
                                <a href="{{ route('main.edit', $absen->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg">
                                   Edit
                                </a>
                                <form action="{{ route('main.destroy', $absen->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Yakin mau hapus data?')"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">
                                Belum ada data absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $Absen->links() }}
        </div>
    </div>
</div>
@endsection