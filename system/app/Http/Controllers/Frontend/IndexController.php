<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Agenda;
use App\Models\Galeri;
use App\Models\SlideFoto;
use App\Models\StrukturOrganisasi;

class IndexController extends Controller
{
    public function index()
    {
        $data['berita'] = Berita::where('status', 'publish')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

        $data['galeri'] = Galeri::where('status', 'publish')
        ->orderBy('created_at', 'desc')
        ->take(6)
        ->get();
        
        $data['agenda'] = Agenda::where('status', 'publish')
        ->orderBy('created_at', 'desc')
        ->take(6)
        ->get();
        $data['poto'] = SlideFoto::all();
        $data['struktur'] = StrukturOrganisasi::orderBy('created_at', 'desc')->get();



        return view('frontend.index', $data);
    }
    public function show($id)
    {
        $data['berita'] = Berita::findOrFail($id);
        $data['berita_lain'] = Berita::where('status', 'publish')
            ->where('id', '!=', $id)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('frontend.berita.detail', $data);
    }
}
