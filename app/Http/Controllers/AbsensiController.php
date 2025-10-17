<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Absensi;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AbsensiController extends Controller
{
    // Fungsi menampilkan rekap absensi dari database
    public function rekap()
    {
        // Ambil semua data absensi dari database (urutan terbaru)
        $absensi = Absensi::latest()->get();

        // Kirim ke view resources/views/absensi/rekap.blade.php
        return view('absensi.rekap', compact('absensi'));
    }
    
    /**
     * Tampilkan halaman scan (kamera scanner)
     */
    public function scanPage()
    {
        return view('absensi.scan');
    }

    /**
     * Endpoint POST — Mencatat absensi dari data QR (pakai AJAX atau input manual)
     */
    public function scan(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer|exists:users,id',
        ]);

        $user = User::find($data['id']);

        // Cek apakah sudah absen hari ini
        $already = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        if ($already) {
            return response()->json([
                'success' => false,
                'message' => 'User sudah absen hari ini.'
            ]);
        }

        // Simpan absensi baru
        $abs = Absensi::create([
            'user_id' => $user->id,
            'tanggal' => now()->toDateString(),
            'waktu' => now()->toTimeString(),
            'status' => 'hadir',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil untuk ' . $user->name,
            'data' => $abs
        ]);
    }

    /**
     * Endpoint GET — Jika QR Code langsung mengarah ke link scan (opsional)
     */
    public function absenGet($id)
    {
        $user = User::findOrFail($id);

        $already = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        if ($already) {
            return view('absensi.result', [
                'user' => $user,
                'message' => 'User sudah absen hari ini.'
            ]);
        }

        Absensi::create([
            'user_id' => $user->id,
            'tanggal' => now()->toDateString(),
            'waktu' => now()->toTimeString(),
            'status' => 'hadir',
        ]);

        return view('absensi.result', [
            'user' => $user,
            'message' => 'Absensi berhasil melalui QR!'
        ]);
    }

    /**
     * Generate QR code unik untuk tiap user
     */
    public function generateQr($id)
    {
        $user = User::findOrFail($id);

        // QR mengarah ke route GET (absenGet)
        $qr = QrCode::size(250)->generate(route('absensi.absenGet', $user->id));

        return view('absensi.qr', compact('user', 'qr'));
    }
}
