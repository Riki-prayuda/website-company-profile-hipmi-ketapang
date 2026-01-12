<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\StrukturOrganisasi;

class OrganisasiController extends Controller
{
    public function index()
    {
        $data['organisasi'] = StrukturOrganisasi::orderBy('created_at', 'desc')->get();
        return view('frontend.struktur_organisasi.index', $data);
    }
}
