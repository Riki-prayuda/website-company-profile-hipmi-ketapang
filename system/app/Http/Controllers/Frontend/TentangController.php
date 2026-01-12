<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\VisiMisi;

class TentangController extends Controller
{
    public function index()
    {
        $data['visi']= VisiMisi::where('status','Visi')->get();
        $data['misi']= VisiMisi::where('status','misi')->get();
        $data['tujuan']= VisiMisi::where('status','tujuan')->get();
        return view('frontend.tentang.index',$data);
    }
}
