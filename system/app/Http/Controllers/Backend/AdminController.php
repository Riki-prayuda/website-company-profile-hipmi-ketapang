<?php

namespace App\Http\Controllers\Backend;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['admin'] = Admin::orderBy('created_at','desc')->get();
        return view('backend.admin.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $admin = new Admin();
        $admin->nama_admin = request('nama');
        $admin->username = request('username');
        $admin->email = request('email');
        $admin->password = Hash::make(request('password'));
        $admin->save();
        return redirect('backend/data_admin')->with('success', 'data berhasil ditambahkan!');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['admin'] = Admin::find($id);
        return view('backend/admin.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $data['admin'] = Admin::find($id);
        return view('backend/admin.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $admin = Admin::find($id);
        $admin->nama_admin = request('nama');
        $admin->username = request('username');
        $admin->email = request('email');
        $admin->password = Hash::make(request('password'));
        $admin->save();
        return redirect('backend/data_admin')->with('success', 'data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Admin::destroy($id);
        return back()->with('error', 'Data Berhasil Dihapus');
    }
}
