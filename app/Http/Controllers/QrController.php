<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi; // Pastikan model Absensi sudah ada
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    /**
     * Halaman utama untuk scan QR.
     */
    public function index()
    {
        // Menampilkan halaman scanner QR
        // Pastikan file resources/views/qr/index.blade.php sudah ada
        return view('qr.index');
    }

    /**
     * Generate QR berdasarkan ID.
     */
    public function generate($id)
    {
        // Data yang akan disimpan di dalam QR
        // Kamu bisa ubah sesuai kebutuhan (misalnya ID user, link absensi, dsb)
        $data = url('/absen?id=' . $id);

        // QR dalam bentuk HTML untuk ditampilkan di browser
        $qr = QrCode::size(250)->generate($data);

        // QR dalam bentuk Base64 (PNG) agar bisa diunduh
        $qrBase64 = base64_encode(QrCode::format('png')->size(250)->generate($data));

        // Kirim data ke view
        return view('qr.generate', compact('qr', 'id', 'data', 'qrBase64'));
    }

    /**
     * Menampilkan detail QR berdasarkan ID.
     */
    public function show($id)
    {
        return response()->json([
            'success' => true,
            'message' => "Menampilkan detail QR dengan ID: $id",
        ]);
    }

    /**
     * Menerima hasil scan QR dan menyimpannya ke database.
     */
    public function absen(Request $request)
    {
        $kode = $request->input('qrcode');

        // Validasi input
        if (!$kode) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak ditemukan dalam request.'
            ], 400);
        }

        // Cek apakah kode sudah pernah digunakan
        $cek = Absensi::where('kode_qr', $kode)->first();

        if ($cek) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ Anda sudah melakukan absensi sebelumnya.'
            ]);
        }

        // Simpan data absensi baru
        Absensi::create([
            'nama' => 'Pengguna ' . rand(100, 999),
            'kode_qr' => $kode,
            'waktu_hadir' => now(),
            'status' => 'Hadir',
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ Absensi berhasil disimpan.'
        ]);
    }
}
