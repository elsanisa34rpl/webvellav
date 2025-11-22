<?php

namespace App\Http\Controllers;

use App\Models\BeritaModel;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $data['berita'] = BeritaModel::orderBy('idberita', 'desc')->get();
        return view('berita.index', $data);
    }

    public function detail($id)
    {
        $data['berita'] = BeritaModel::findOrFail($id);
        return view('berita.show', $data);
    }
}
