<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\BeritaModel;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $data['berita'] = BeritaModel::orderBy('idberita', 'desc')->get();
        return view('admin.berita.index', $data);
    }

    public function tambah()
    {
        return view('admin.berita.create');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fotoName = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads'), $fotoName);
        }

        BeritaModel::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoName,
        ]);

        return redirect('admin/berita')->with('success', 'Berita berhasil disimpan.');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $berita = BeritaModel::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    // Simpan perubahan data
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
        ]);

        $berita = BeritaModel::findOrFail($id);
        $fotoName = $berita->foto;

        // jika ada file baru
        if ($request->hasFile('foto')) {
            // hapus file lama jika ada
            if ($fotoName && file_exists(public_path('uploads/' . $fotoName))) {
                unlink(public_path('uploads/' . $fotoName));
            }

            $foto = $request->file('foto');
            $fotoName = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads'), $fotoName);
        }

        $berita->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoName,
        ]);

        return redirect('admin/berita')->with('success', 'Berita berhasil diupdate.');
    }

    // Hapus berita
    public function destroy($id)
    {
        $berita = BeritaModel::findOrFail($id);

        if ($berita->foto && file_exists(public_path('uploads/' . $berita->foto))) {
            unlink(public_path('uploads/' . $berita->foto));
        }

        $berita->delete();
        return redirect('admin/berita')->with('success', 'Berita berhasil dihapus.');
    }
}
