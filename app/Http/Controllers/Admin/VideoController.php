<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\VideoModel;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $data['video'] = VideoModel::orderBy('idvideo', 'desc')->get();
        return view('admin.video.index', $data);
    }

    public function tambah()
    {
        return view('admin.video.create');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'video' => 'required|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:20000',
        ]);

        $videoName = null;
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $videoName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $videoName);
        }

        VideoModel::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'video' => $videoName,
        ]);

        return redirect('admin/video')->with('success', 'Video berhasil disimpan.');
    }

    public function edit($id)
    {
        $video = VideoModel::findOrFail($id);
        return view('admin.video.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'video' => 'nullable|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:20000',
        ]);

        $video = VideoModel::findOrFail($id);
        $videoName = $video->video;

        if ($request->hasFile('video')) {
            if ($videoName && file_exists(public_path('uploads/' . $videoName))) {
                unlink(public_path('uploads/' . $videoName));
            }

            $file = $request->file('video');
            $videoName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $videoName);
        }

        $video->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'video' => $videoName,
        ]);

        return redirect('admin/video')->with('success', 'Video berhasil diupdate.');
    }

    public function destroy($id)
    {
        $video = VideoModel::findOrFail($id);

        if ($video->video && file_exists(public_path('uploads/' . $video->video))) {
            unlink(public_path('uploads/' . $video->video));
        }

        $video->delete();
        return redirect('admin/video')->with('success', 'Video berhasil dihapus.');
    }
}
