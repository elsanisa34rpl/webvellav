<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Subbab;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('subbab')->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $subbabs = Subbab::all();
        return view('admin.courses.create', compact('subbabs'));
    }

    public function accept($id)
    {
        $course = Course::findOrFail($id);
        $course->status = 'Diterima';
        $course->save();

        return back()->with('success', 'Course berhasil diterima.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg,webp,svg,gif|max:2048',
            'document' => 'file|mimes:pdf,doc,docx,ppt,pptx|max:5120',
            'idsubbab' => 'nullable|exists:subbabs,idsubbab',
        ]);

        $thumbnailPath = $request->file('thumbnail')?->store('thumbnails', 'public');
        $documentPath = $request->file('document')?->store('documents', 'public');

        Course::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'thumbnail' => $thumbnailPath,
            'document' => $documentPath,
            'idsubbab' => $request->idsubbab,
            'status' => 'Diterima',
            'iduser' => 0,
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil ditambahkan.');
    }

    public function edit(Course $course)
    {
        $subbabs = Subbab::all();
        return view('admin.courses.edit', compact('course', 'subbabs'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg|max:2048',
            'document' => 'file|mimes:pdf,doc,docx,ppt,pptx|max:5120',
            'idsubbab' => 'nullable|exists:subbabs,idsubbab',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
            $course->thumbnail = $thumbnailPath;
        }

        if ($request->hasFile('document')) {
            if ($course->document) {
                Storage::disk('public')->delete($course->document);
            }
            $documentPath = $request->file('document')->store('documents', 'public');
            $course->document = $documentPath;
        }


        $course->judul = $request->judul;
        $course->deskripsi = $request->deskripsi;
        $course->idsubbab = $request->idsubbab;
        $course->save();

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil diupdate.');
    }

    public function destroy(Course $course)
    {
        Storage::disk('public')->delete($course->thumbnail);
        Storage::disk('public')->delete($course->document);
        $course->delete();

        return back()->with('success', 'Course berhasil dihapus.');
    }
}
