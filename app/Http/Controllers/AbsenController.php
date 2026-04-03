<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AbsenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Absen = Absensi::latest()->paginate(10);

        return view('main.index', compact('Absen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('main.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaPengguna' => 'required',
            'keteranganPengguna' => 'required',
            'waktuPengguna' => 'required',
        ]);
        Absensi::create([
            'nama' => $request->namaPengguna,
            'keterangan' => $request->keteranganPengguna,
            'waktu' => $request->waktuPengguna,
        ]);

        return redirect()->route('main.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Absensi $absensi)
    {
        return view('main.detail', ['absen' => $absensi]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Absensi $absensi)
    {
        return view('main.edit', compact('absensi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Absensi $absensi)
    {
        $request->validate([
            'namaPengguna' => 'required',
            'keteranganPengguna' => 'required',
            'waktuPengguna' => 'required',
        ]);
        $absensi->update([
            'nama' => $request->namaPengguna,
            'keterangan' => $request->keteranganPengguna,
            'waktu' => $request->waktuPengguna,
        ]);

        return redirect()->route('main.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Absensi $absensi)
    {
        $absensi->delete();

        return redirect()
            ->route('main.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    public function dashboard2()
    {
        $Absen = Absensi::latest()->paginate(10); // ambil data seperti dashboard utama

        return view('main.dashboard2', compact('Absen'));
    }
}
