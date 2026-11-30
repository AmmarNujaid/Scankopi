<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disease;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DiseaseController extends Controller
{
    public function index(): View
    {
        $diseases = Disease::latest()->paginate(10);

        return view('admin.diseases.index', compact('diseases'));
    }

    public function create(): View
    {
        return view('admin.diseases.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'symptoms' => 'required',
            'treatment' => 'required',
        ]);

        try {
            Disease::create($validated);

            return redirect()
                ->route('admin.diseases.index')
                ->with('success', 'Penyakit berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan penyakit.');
        }
    }

    public function edit(Disease $disease): View
    {
        return view('admin.diseases.edit', compact('disease'));
    }

    public function update(Request $request, Disease $disease): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'symptoms' => 'required',
            'treatment' => 'required',
        ]);

        try {
            $disease->update($validated);

            return redirect()
                ->route('admin.diseases.index')
                ->with('success', 'Penyakit berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui penyakit.');
        }
    }

    public function destroy(Disease $disease): RedirectResponse
    {
        try {
            $disease->delete();

            return redirect()
                ->route('admin.diseases.index')
                ->with('success', 'Penyakit berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menghapus penyakit.');
        }
    }
}
