<?php

namespace App\Http\Controllers;

use App\Models\ForumcommentModel;
use App\Models\ForumlikeModel;
use App\Models\ForumModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    public function index()
    {
        $data['forum'] = ForumModel::with(['like', 'comment', 'user'])->orderBy('idforum', 'desc')->get();
        return view('forum.index', $data);
    }

    public function tambah()
    {
        return view('forum.tambah');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoName = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads'), $fotoName);
        }

        ForumModel::create([
            'iduser' => Auth::id(), // atau $request->iduser jika tanpa login
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoName,
        ]);

        return redirect('forum')->with('success', 'Forum berhasil ditambahkan.');
    }

    public function detail($id)
    {
        $forum = ForumModel::with(['like', 'comment', 'comment.user', 'user'])->findOrFail($id);
        // return response()->json($forum);

        return view('forum.show', compact('forum'));
    }

    public function like($idforum)
    {
        $existing = ForumlikeModel::where('idforum', $idforum)->where('iduser', auth()->id())->first();
        if ($existing) {
            $existing->delete();
        } else {
            ForumlikeModel::create([
                'idforum' => $idforum,
                'iduser' => auth()->id(),
            ]);
        }

        return back();
    }


    public function comment(Request $request, $idforum)
    {
        $request->validate([
            'comment' => 'required|string',
            'file' => 'nullable|file|max:2048',
        ]);

        $filename = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
        }

        ForumcommentModel::create([
            'idforum' => $idforum,
            'iduser' => auth()->id(), // pastikan user login
            'comment' => $request->comment,
            'file' => $filename,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }
}
