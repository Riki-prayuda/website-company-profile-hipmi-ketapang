<?php

namespace App\Http\Controllers\Backend;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SlideFoto;

class SlideFotoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['poto'] = SlideFoto::orderBy('created_at', 'desc')->get();
        return view('backend.slide_foto.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.slide_foto.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $poto = new SlideFoto();
        $poto->nama = request('nama');
        $poto->deskripsi = request('deskripsi');
        $poto->handleUploadPoto();
        $poto->save();
        return redirect('backend/slide_foto')->with('success', 'data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['poto'] = SlideFoto::find($id);
        return view('backend/slide_foto.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['poto'] = SlideFoto::find($id);
        return view('backend/slide_foto.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $poto = SlideFoto::find($id);
        $poto->nama = request('nama');
        $poto->deskripsi = request('deskripsi');
        $poto->handleUploadPoto();
        $poto->save();
        return redirect('backend/slide_foto')->with('success', 'data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
{
    $poto = SlideFoto::findOrFail($id);

    if ($poto->poto) {
        $path = public_path('app/poto/' . $poto->poto);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $poto->delete();
    return back()->with('error', 'Gambar berhasil dihapus!');
}
}
