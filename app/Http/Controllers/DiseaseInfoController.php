<?php

namespace App\Http\Controllers;

use App\Models\Disease;

class DiseaseInfoController extends Controller
{
    public function index()
    {
        $diseases = Disease::latest()->get();

        return view('diseases.index', compact('diseases'));
    }
}
