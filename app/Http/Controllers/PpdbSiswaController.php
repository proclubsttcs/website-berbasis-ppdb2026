<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ppdb;
use App\Models\PpdbFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // <--- WAJIB ADA INI (Import PDF)

class PpdbSiswaController extends Controller
{
    public function dashboard()
    {
        // ... (kode dashboard biarkan saja) ...
        $user = Auth::user();
        
        $ppdb = Ppdb::firstOrCreate(
            ['user_id' => $user->id],
            ['nisn' => $user->nisn ?? '-', 'nama_lengkap' => $user->name]
        );

        if (!$ppdb->file) {
            PpdbFile::create(['ppdb_id' => $ppdb->id]);
            $ppdb->load('file');
        }

        return view('siswa.dashboard', compact('ppdb'));
    }

    public function update(Request $request)
    {
        // ... (kode update biarkan saja) ...
        $ppdb = Auth::user()->ppdb;
        if($ppdb->is_locked) return back()->with('error', 'Data sudah dikunci!');

        $request->validate([
            'nama_lengkap' => 'required',
            'asal_sekolah' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ]);

        $ppdb->update($request->all());
        return back()->with('success', 'Biodata berhasil disimpan!');
    }

    public function upload(Request $request)
    {
        $ppdb = Auth::user()->ppdb;
        if($ppdb->is_locked) return back()->with('error', 'Data sudah dikunci!');

        // DAFTAR SEMUA FILE (Termasuk yang baru)
        $files = [
            'kk', 'pas_foto', 'akte', 
            'skhun', 'ktp_ortu', 'skkb', // <--- TAMBAHAN BARU
            'pkh', 'kip'
        ];
        
        foreach($files as $key) {
            if($request->hasFile($key)) {
                // Hapus file lama jika ada
                if($ppdb->file && $ppdb->file->$key) {
                    Storage::disk('public')->delete($ppdb->file->$key);
                }
                
                // Simpan file baru
                $path = $request->file($key)->store('ppdb', 'public');
                
                // Update database
                $ppdb->file()->update([$key => $path]);
            }
        }
        return back()->with('success', 'Berkas berhasil diupload!');
    }

    public function lock()
    {
        $ppdb = Auth::user()->ppdb;

        // CEK KELENGKAPAN WAJIB (Termasuk yang baru)
        if(
            !$ppdb->file->kk || 
            !$ppdb->file->pas_foto || 
            !$ppdb->file->akte ||
            !$ppdb->file->skhun ||      // Cek SKHUN
            !$ppdb->file->ktp_ortu ||   // Cek KTP Ortu
            !$ppdb->file->skkb          // Cek SKKB
        ) {
            return back()->with('error', 'Harap lengkapi semua dokumen WAJIB (KK, Foto, Akte, SKHUN, KTP Ortu, SKKB) sebelum mengunci data!');
        }

        $ppdb->update(['is_locked' => true]);
        return back()->with('success', 'Data berhasil dikunci. Tunggu pengumuman!');
    }

    // === TAMBAHKAN FUNGSI INI ===
    public function cetak()
    {
        $ppdb = Auth::user()->ppdb;

        // Cek apakah status sudah Lulus (Approved)
        if ($ppdb->status != 'approved') {
            return redirect()->back()->with('error', 'Maaf, Anda belum dinyatakan lulus.');
        }

        // Load View PDF
        // Pastikan file view 'siswa.cetak_bukti' sudah dibuat di langkah sebelumnya
        $pdf = Pdf::loadView('siswa.cetak_bukti', compact('ppdb'));
        
        // Atur Ukuran Kertas A4
        $pdf->setPaper('a4', 'portrait');

        // Tampilkan PDF di browser (stream)
        return $pdf->stream('Bukti_Lulus_' . $ppdb->nisn . '.pdf');
    }
}