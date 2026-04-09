<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Tugas;

class LandingController extends Controller
{
    public function index()
    {
        $materi = Materi::latest()->get();
        $tugas = Tugas::latest()->get();

        return view('landing', compact('materi', 'tugas'));
        
    }
        public function materi()
    {
        $materi = Materi::latest()->get();
        return view('materi', compact('materi'));
    }

    public function tugas()
    {
        $tugas = Tugas::latest()->get();
        return view('tugas', compact('tugas'));
    }
}