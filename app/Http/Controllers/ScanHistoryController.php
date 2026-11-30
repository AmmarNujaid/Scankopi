<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scan;
use Illuminate\View\View;

class ScanHistoryController extends Controller
{
    public function index(): View
    {
        $scans = Scan::with(['user', 'disease'])
            ->latest()
            ->paginate(10);

        return view('admin.scan-history.index', compact('scans'));
    }
}
