<?php

namespace App\Http\Controllers\Backend;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str; 

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['berita'] = Berita::orderBy('created_at','desc')->get();
        return view('backend.berita.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.berita.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $berita = new Berita();
        $berita->judul_berita = request('judul_berita');
        $berita->isi_berita = request('isi_berita');
        $berita->tanggal_publish = request('tanggal_publish');
        $berita->penulis = request('penulis');
        $berita->status = request('status');
        $berita->handleUploadPoto();
        $berita->save();
        return redirect('backend/berita')->with('success', 'data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['berita'] = Berita::find($id);
        return view('backend/berita.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['berita'] = Berita::find($id);
        return view('backend/berita.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $berita = Berita::find($id);
        $berita->judul_berita = request('judul_berita');
        $berita->isi_berita = Str::slug(request('isi_berita'));
        $berita->tanggal_publish = request('tanggal_publish');
        $berita->penulis = request('penulis');;
         $berita->status = request('status');
        $berita->handleUploadPoto();
        $berita->save();
        return redirect('backend/berita')->with('success', 'data berhasil diperbarui!');
       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $berita = Berita::findOrFail($id);

    if ($berita->poto) {
        $path = public_path('app/berita/' . $berita->poto);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $berita->delete();
    return back()->with('error', 'data berhasil dihapus!');
}
     public function draft($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->status = 'draft';
        $berita->save();

        return back()->with('success', 'berita berhasil diarsipkan!');
    }

    public function post($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->status = 'publish';
        $berita->save();

        return back()->with('success', 'berita berhasil diposting!');
    }
}
