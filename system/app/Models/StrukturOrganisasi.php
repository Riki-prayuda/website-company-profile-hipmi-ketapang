<?php

namespace App\Models;

use App\Models\Model;
use Illuminate\Support\Str;

class StrukturOrganisasi extends Model
{
    protected $table = 'struktur_organisasi';

    function handleUploadPoto()
    {
        if (request()->hasFile('poto')) {
            $poto = request()->file('poto');
            $destination = "struktur_organisasi";
            $randomStr = Str::random(5);
            $filename = time() . "-"  . $randomStr . "."  . $poto->extension();
            $url = $poto->storeAs($destination, $filename);
            $this->poto = "app/" . $url;
            $this->save();
        }
    }

}
