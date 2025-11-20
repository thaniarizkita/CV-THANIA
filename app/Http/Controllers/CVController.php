<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;

class CVController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function index()
    {
        $biodata = Biodata::with(['pendidikan', 'pengalaman', 'keahlian', 'portofolio'])->first();
        return view('cv.index', compact('biodata'));
    }

    public function pendidikan()
    {
        $biodata = Biodata::with('pendidikan')->first();
        return view('cv.pendidikan', compact('biodata'));
    }

    public function pengalaman()
    {
        $biodata = Biodata::with('pengalaman')->first();
        return view('cv.pengalaman', compact('biodata'));
    }

    public function keahlian()
    {
        $biodata = Biodata::with('keahlian')->first();
        return view('cv.keahlian', compact('biodata'));
    }

    public function portofolio()
    {
        $biodata = Biodata::with('portofolio')->first();
        return view('cv.portofolio', compact('biodata'));
    }
}