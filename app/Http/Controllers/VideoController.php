<?php

namespace App\Http\Controllers;

use App\Models\VideoModel;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $data['videos'] = VideoModel::orderBy('idvideo', 'desc')->get();
        return view('video.index', $data);
    }

    public function detail($id)
    {
        $data['video'] = VideoModel::findOrFail($id);
        return view('video.show', $data);
    }
}
