<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subbab;

class SubbabController extends Controller
{
    public function index()
    {
        $subbabs = Subbab::all();
        return view('admin.subbabs.index', compact('subbabs'));
    }

    public function create()
    {
        return view('admin.subbabs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'namasubbab' => 'required|string|max:255',
        ]);

        Subbab::create([
            'namasubbab' => $request->namasubbab,
        ]);

        return redirect()->route('admin.subbabs.index')->with('success', 'Subbab berhasil ditambahkan.');
    }

    public function edit($idsubbab)
    {
        $subbab = Subbab::findOrFail($idsubbab);
        return view('admin.subbabs.edit', compact('subbab'));
    }

    public function update(Request $request, $idsubbab)
    {
        $request->validate([
            'namasubbab' => 'required|string|max:255',
        ]);

        $subbab = Subbab::findOrFail($idsubbab);
        $subbab->namasubbab = $request->namasubbab;
        $subbab->save();

        return redirect()->route('admin.subbabs.index')->with('success', 'Subbab berhasil diupdate.');
    }

    public function destroy($idsubbab)
    {
        $subbab = Subbab::findOrFail($idsubbab);
        $subbab->delete();

        return redirect()->route('admin.subbabs.index')->with('success', 'Subbab berhasil dihapus.');
    }
}
