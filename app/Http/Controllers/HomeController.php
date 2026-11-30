<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Scan;

class HomeController extends Controller
{
    public function index()
    {
        // Menghitung jumlah akun pekerja
        $activeUsers = User::where('role', 'pekerja')->count();

        // Menghitung rata-rata confidence hasil analisis
        $averageAccuracy = Scan::whereNotNull('confidence')
            ->avg('confidence');

        $averageAccuracy = round($averageAccuracy ?? 0, 2);

        // Menghitung jumlah jenis penyakit yang pernah terdeteksi
        $detectedDiseases = Scan::whereNotNull('disease_id')
            ->distinct('disease_id')
            ->count('disease_id');

        return view('landing.index', compact(
            'activeUsers',
            'averageAccuracy',
            'detectedDiseases'
        ));
    }
}
