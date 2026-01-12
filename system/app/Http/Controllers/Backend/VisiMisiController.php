<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VisiMisi;
class VisiMisiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['visi_misi'] = VisiMisi::orderBy('created_at','desc')->get();
        return view('backend.visi_misi.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.visi_misi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $visimisi = new VisiMisi();
        $visimisi->status = request('status');
        $visimisi->isi = request('isi');
        $visimisi->save();
        return redirect('backend/visi_misi')->with('success', 'data berhasil ditambahkan!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data ['visi_misi'] = VisiMisi::find($id);
        return view('backend.visi_misi.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data ['visi_misi'] = VisiMisi::find($id);
        return view('backend.visi_misi.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $visimisi = VisiMisi::find($id);
        $visimisi->status = request('status');
        $visimisi->isi = request('isi');
        $visimisi->save();
        return redirect('backend/visi_misi')->with('success', 'data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        VisiMisi::destroy($id);
         return back()->with('error', 'Data Berhasil Dihapus');
       
    }
}
