<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StrukturOrganisasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['organisasi'] = StrukturOrganisasi::orderBy('created_at', 'desc')->get();
        return view('backend.struktur_organisasi.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
  public function create()
{
   
    return view('backend.struktur_organisasi.create');
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $organisasi = new StrukturOrganisasi();
        $organisasi->nama = request('nama');
        $organisasi->jabatan = request('jabatan');
        $organisasi->deskripsi = Request('deskripsi');
        $organisasi->handleUploadPoto();
        $organisasi->save();
        return redirect('backend/struktur_organisasi')->with('success', 'data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['organisasi'] = StrukturOrganisasi::find($id);
        return view('backend/struktur_organisasi.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['organisasi'] = StrukturOrganisasi::find($id);
        return view('backend/struktur_organisasi.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $organisasi = StrukturOrganisasi::find($id);
        $organisasi->nama = request('nama');
        $organisasi->jabatan = request('jabatan');
        $organisasi->deskripsi = request('deskripsi');
        $organisasi->handleUploadPoto();
        $organisasi->save();
        return redirect('backend/struktur_organisasi')->with('success', 'data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $organisasi = StrukturOrganisasi::findOrFail($id);

        if ($organisasi->poto) {
            $path = public_path('app/organisasi/' . $organisasi->poto);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $organisasi->delete();
        return back()->with('error', 'data berhasil dihapus!');
    }
}
