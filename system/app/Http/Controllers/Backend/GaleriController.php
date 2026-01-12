<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galeri = Galeri::orderBy('created_at' , 'desc')->get();
        return view('backend.galeri.index', compact('galeri'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.galeri.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $galeri = new Galeri();
        $galeri->judul_galeri = request('judul_galeri');
        $galeri->deskripsi = request('deskripsi'); 
        $galeri->status = request('status');
        $galeri->kategori = request('kategori');
        $galeri->handleUploadPoto();
        $galeri->save();
        return redirect('backend/galeri')->with('success', 'data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $data['galeri'] = Galeri::find($id);
        return view('backend/Galeri.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['galeri'] = Galeri::find($id);
        return view('backend/galeri.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $galeri = Galeri::find($id);
        $galeri->judul_galeri = request('judul_galeri');
        $galeri->deskripsi = request('deskripsi'); 
        $galeri->status = request('status');
        $galeri->kategori = request('kategori');
        $galeri->handleUploadPoto();
        $galeri->save();
        return redirect('backend/galeri')->with('success', 'data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $galeri = Galeri::findOrFail($id);

    if ($galeri->poto) {
        $path = public_path('app/galeri/' . $galeri->poto);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $galeri->delete();
    return back()->with('error', 'data berhasil dihapus!');
}

     public function draft($id)
    {
        $galeri = Galeri::findOrFail($id);
        $galeri->status = 'draft';
        $galeri->save();

        return back()->with('success', 'gambar berhasil diarsipkan!');
    }

    public function post($id)
    {
        $galeri = Galeri::findOrFail($id);
        $galeri->status = 'publish';
        $galeri->save();

        return back()->with('success', 'gambar berhasil diposting!');
    }
}
