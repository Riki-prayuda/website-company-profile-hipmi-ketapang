<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galeri;

class GaleriController extends Controller
{
    public function index(){
        $data['galeri'] = Galeri::where('status', 'publish')
        ->orderBy('created_at', 'desc')
        ->paginate(6);
         $data['kategori'] = Galeri::select('kategori')->distinct()->get();

        return view('frontend.galeri.index', $data);
    }
}
