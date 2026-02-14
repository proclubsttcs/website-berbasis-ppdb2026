<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ppdb;
use Barryvdh\DomPDF\Facade\Pdf;
class PpdbAdminController extends Controller
{
    public function index()
    {
        $ppdbs = Ppdb::latest()->get();
        return view('admin.ppdb.index', compact('ppdbs'));
    }

    public function show($id)
    {
        $ppdb = Ppdb::with('file', 'user')->findOrFail($id);
        return view('admin.ppdb.show', compact('ppdb'));
    }

    public function verifikasi(Request $request, $id)
    {
        $ppdb = Ppdb::findOrFail($id);
        $ppdb->update([
            'status' => $request->status,
            'message' => $request->message
        ]);
        return redirect()->route('admin.ppdb.index')->with('success', 'Status siswa diperbarui!');
    }

    public function cetak()
    {
        $ppdb = Auth::user()->ppdb;

        // Cek keamanan: Hanya status 'approved' yang boleh cetak
        if ($ppdb->status != 'approved') {
            return back()->with('error', 'Anda belum dinyatakan lulus.');
        }

        // Load View PDF
        $pdf = Pdf::loadView('siswa.cetak_bukti', compact('ppdb'));
        
        // Set ukuran kertas A4 Portrait
        $pdf->setPaper('a4', 'portrait');

        // Download file
        return $pdf->stream('Bukti_Lulus_' . $ppdb->nisn . '.pdf');
    }
    

    // Import PDF di paling atas file: use Barryvdh\DomPDF\Facade\Pdf;

    public function laporan()
    {
        // Ambil tahun sekarang
        $tahun = date('Y');

        // Ambil data siswa yang mendaftar tahun ini, urutkan dari nama
        $data = Ppdb::whereYear('created_at', $tahun)
                    ->orderBy('nama_lengkap', 'asc')
                    ->get();

        // Load View PDF
        $pdf = Pdf::loadView('admin.ppdb.laporan', compact('data', 'tahun'));
        
        // Set Kertas Landscape (Melebar) agar muat banyak kolom
        $pdf->setPaper('a4', 'landscape');

        // Download
        return $pdf->stream('Laporan_PPDB_' . $tahun . '.pdf');
    }
}