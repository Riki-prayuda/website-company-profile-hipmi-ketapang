<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Agenda::where('status', 'publish');

        // fitur pencarian
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($x) use ($q) {
                $x->where('judul_agenda', 'like', "%$q%")
                    ->orWhere('deskripsi', 'like', "%$q%");
            });
        }

        $data['agenda'] = $query->orderBy('created_at', 'desc')->paginate(6);
        return view('frontend.agenda.index', $data);
    }

    public function show($id)
    {
        $data['agenda'] = Agenda::findOrFail($id);
        $data['agenda_lain'] = Agenda::where('status', 'publish')
            ->where('id', '!=', $id)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('frontend.agenda.detail', $data);
    }
}
