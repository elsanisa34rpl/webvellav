<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Subbab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    // Menampilkan daftar semua course
    public function index()
    {
        $userId = Auth::id();

        $subbabs = Subbab::with(['courses' => function ($query) use ($userId) {
            $query->where(function ($q) use ($userId) {
                $q->where('status', 'Diterima')
                    ->orWhere(function ($q2) use ($userId) {
                        $q2->where('status', 'Menunggu konfirmasi')
                            ->where('iduser', $userId);
                    });
            });
        }])
            ->whereHas('courses', function ($query) use ($userId) {
                $query->where('status', 'Diterima')
                    ->orWhere(function ($q2) use ($userId) {
                        $q2->where('status', 'Menunggu konfirmasi')
                            ->where('iduser', $userId);
                    });
            })
            ->get();

        return view('course.index', compact('subbabs'));
    }

    public function coursehapus($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return redirect()->route('course.index')->with('success', 'Materi berhasil dihapus');
    }


    public function tambah()
    {
        $data['subbabs'] = Subbab::all();
        return view('course.tambah', $data);
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'idsubbab' => 'required|exists:subbabs,idsubbab',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'document' => 'nullable|mimes:pdf,docx|max:5120',
        ]);

        $course = new Course();
        $course->iduser = Auth::user()->id;
        $course->idsubbab = $request->idsubbab;
        $course->judul = $request->judul;
        $course->deskripsi = $request->deskripsi;
        $course->status = 'Menunggu Konfirmasi'; // Atau default lainnya

        if ($request->hasFile('thumbnail')) {
            $course->thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($request->hasFile('document')) {
            $course->document = $request->file('document')->store('documents', 'public');
        }

        $course->save();

        return redirect()->route('course.show', $course->id)->with('success', 'Materi berhasil ditambahkan');
    }

    // Menampilkan detail dari satu course berdasarkan id
    public function show($id)
    {
        $course = Course::findOrFail($id);
        return view('course.show', compact('course'));
    }

    // Menampilkan detail dari satu subbab berdasarkan id
    public function showSubbab($id)
    {
        $subbab = \App\Models\Subbab::with('courses')->findOrFail($id);
        return view('course.subbab', compact('subbab'));
    }
}
