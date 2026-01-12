<?php

namespace App\Models;

use App\Models\Model;
use Illuminate\Support\Str;

class SlideFoto extends Model
{
    protected $table = 'slide_poto';
    function handleUploadPoto()
    {
        if (request()->hasFile('poto')) {
            $poto = request()->file('poto');
            $destination = "slidefoto";
            $randomStr = Str::random(5);
            $filename = time() . "-"  . $randomStr . "."  . $poto->extension();
            $url = $poto->storeAs($destination, $filename);
            $this->poto = "app/" . $url;
            $this->save();

        }
}
}
