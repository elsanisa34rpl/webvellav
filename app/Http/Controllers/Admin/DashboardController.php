<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Models\Subbab;

class DashboardController extends Controller
{
    public function index()
    {
        $artikelCount = Subbab::count();
        $courseCount = Course::count();
        $userCount = User::count();

        return view('admin.dashboard.index', compact(
            'artikelCount',
            'courseCount',
            'userCount'
        ));
    }
}
