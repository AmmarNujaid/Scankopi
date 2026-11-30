<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\Scan;
use App\Models\Disease;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan.scan');
    }

    public function process(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,bmp,webp|max:5120',
            'scan_method' => 'required|in:camera,upload',
        ]);

        $image = $request->file('image');

        $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();

        // Simpan gambar asli ke storage/app/public/scan
        $path = $image->storeAs('scan', $filename, 'public');

        try {
            // Kirim gambar ke Flask API
            $response = Http::connectTimeout(5)
                ->timeout(60)
                ->attach(
                    'image',
                    $image->getContent(),
                    $filename
                )
                ->post('http://127.0.0.1:5000/predict');

            if (!$response->successful()) {
                Log::error('Flask API gagal memproses gambar.', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                Storage::disk('public')->delete($path);

                return response()->json([
                    'success' => false,
                    'error' => 'Gagal memproses gambar. Silakan coba lagi.',
                ], 502);
            }

            $result = $response->json();

            // Pastikan respons Flask valid
            if (
                !is_array($result) ||
                !isset($result['predicted_label']) ||
                !isset($result['confidence'])
            ) {
                throw new \RuntimeException('Format respons Flask tidak valid.');
            }

            $predictedLabel = $result['predicted_label'];

            // Cari penyakit berdasarkan hasil prediksi CNN
            $disease = Disease::where('name', $predictedLabel)->first();

            if (!$disease) {
                throw new \RuntimeException(
                    'Data penyakit "' . $predictedLabel . '" tidak ditemukan.'
                );
            }

            // Simpan hasil analisis ke database
            $scan = Scan::create([
                'user_id' => Auth::id(),
                'disease_id' => $disease->id,
                'image_path' => $path,
                'result_image_path' => null,
                'scan_method' => $request->scan_method,
                'confidence' => $result['confidence'],
            ]);

            return response()->json([
                'success' => true,
                'redirect_url' => route('scan.result', $scan),
                'scan_id' => $scan->id,
            ]);

        } catch (\Throwable $e) {
            // Hapus gambar jika proses gagal
            Storage::disk('public')->delete($path);

            Log::error('ScanKopi processing error.', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Terjadi kesalahan saat melakukan analisis. Pastikan layanan deteksi sedang berjalan.',
            ], 500);
        }
    }

    public function show(Scan $scan)
    {
        // Pastikan pengguna hanya dapat melihat hasil scan miliknya
        if ((int) $scan->user_id !== (int) Auth::id()) {
            abort(403);
        }

        return view('scan.scan-result', compact('scan'));
    }

    public function history()
    {
        $scans = Scan::with('disease')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('scan.scan-history', compact('scans'));
    }
}
