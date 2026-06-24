<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Landing page
    public function index()
    {
        // Jika dari halaman sukses klik "Cek Status Surat Lain", buka modal otomatis
        $bukaCekStatus = request()->query('cek') == '1';
        return view('user.landing', compact('bukaCekStatus'));
    }

    // Proses validasi NIK
    public function validasiNik(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16',
        ]);

        $nikHash  = hash('sha256', $request->nik);
        $penduduk = Penduduk::where('nik_hash', $nikHash)->first();

        if (!$penduduk) {
            return back()->withErrors([
                'nik' => 'NIK tidak ditemukan. Pastikan NIK Anda terdaftar di Desa Payudan Dungdang.'
            ])->withInput();
        }

        session([
            'penduduk_id'   => $penduduk->id,
            'penduduk_nama' => $penduduk->nama,
            'penduduk_nik'  => $request->nik,
        ]);

        return redirect()->route('user.pilih-surat');
    }

    // Halaman pilih jenis surat
    public function pilihSurat()
    {
        if (!session('penduduk_id')) {
            return redirect()->route('user.index')->withErrors(['nik' => 'Silakan validasi NIK terlebih dahulu.']);
        }

        $jenisSurat = JenisSurat::with('kategori')
            ->where('is_active', 1)
            ->get()
            ->groupBy('kategori.nama_kategori');

        return view('user.pilih-surat', compact('jenisSurat'));
    }

    // Halaman form pengajuan surat
    public function formPengajuan(Request $request, $jenisSuratId)
    {
        if (!session('penduduk_id')) {
            return redirect()->route('user.index')->withErrors(['nik' => 'Silakan validasi NIK terlebih dahulu.']);
        }

        $jenisSurat = JenisSurat::with('kategori')->findOrFail($jenisSuratId);

        $expiredAt = now()->addMinutes($jenisSurat->kategori->timeout_menit);
        session(['expired_at' => $expiredAt]);

        return view('user.form-pengajuan', compact('jenisSurat', 'expiredAt'));
    }

    // Proses submit pengajuan surat
    public function submitPengajuan(Request $request, $jenisSuratId)
    {
        if (!session('penduduk_id')) {
            return redirect()->route('user.index');
        }

        // Cek timeout
        $expiredAt = session('expired_at');
        if ($expiredAt && now()->gt($expiredAt)) {
            session()->forget(['penduduk_id', 'penduduk_nama', 'penduduk_nik', 'expired_at']);
            return redirect()->route('user.index')->withErrors([
                'nik' => 'Waktu pengisian habis. Silakan ulangi pengajuan.'
            ]);
        }

        $jenisSurat = JenisSurat::with('kategori')->findOrFail($jenisSuratId);

        $request->validate([
            'keterangan_tambahan' => 'nullable|string',
            'file_pendukung'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $filePath = null;
        if ($request->hasFile('file_pendukung')) {
            $filePath = $request->file('file_pendukung')->store('file_pendukung', 'public');
        }

        $pengajuan = PengajuanSurat::create([
            'penduduk_id'         => session('penduduk_id'),
            'jenis_surat_id'      => $jenisSuratId,
            'status'              => 'menunggu',
            'keterangan_tambahan' => $request->keterangan_tambahan,
            'file_pendukung'      => $filePath,
            'expired_at'          => session('expired_at'),
        ]);

        // Simpan NIK sementara untuk ditampilkan di halaman sukses
        $nik = session('penduduk_nik');

        // Hapus session setelah submit
        session()->forget(['penduduk_id', 'penduduk_nama', 'penduduk_nik', 'expired_at']);

        return redirect()->route('user.sukses', $pengajuan->id)->with('nik', $nik);
    }

    // Halaman sukses — tampil detail pengajuan
    public function sukses($pengajuanId)
    {
        $pengajuan = PengajuanSurat::with(['penduduk', 'jenisSurat.kategori'])
            ->findOrFail($pengajuanId);

        // Ambil NIK dari session (di-flash saat redirect)
        $nik = session('nik') ?? '****************';

        return view('user.sukses', compact('pengajuan', 'nik'));
    }

    // Cek status pengajuan via NIK (AJAX)
    public function cekStatus(Request $request)
    {
        $request->validate(['nik' => 'required|digits:16']);

        $nikHash  = hash('sha256', $request->nik);
        $penduduk = Penduduk::where('nik_hash', $nikHash)->first();

        if (!$penduduk) {
            return response()->json([
                'success' => false,
                'message' => 'NIK tidak ditemukan. Pastikan NIK Anda terdaftar di Desa Payudan Dungdang.',
            ]);
        }

        $pengajuan = PengajuanSurat::with('jenisSurat')
            ->where('penduduk_id', $penduduk->id)
            ->latest()
            ->get()
            ->map(fn($p) => [
                'nama'        => $penduduk->nama,
                'jenis_surat' => $p->jenisSurat->nama_surat,
                'nomor_surat' => $p->nomor_surat,
                'status'      => $p->status,
                'tanggal'     => $p->created_at->translatedFormat('d F Y'),
            ]);

        return response()->json([
            'success'   => true,
            'pengajuan' => $pengajuan,
        ]);
    }
}
