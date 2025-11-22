<?php

// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;
use App\Models\Subbab;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Load all subbabs with their courses
        $subbabs = Subbab::with('courses')->get();

        return view('home', compact('subbabs'));
    }
}
