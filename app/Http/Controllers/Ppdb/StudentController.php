<?php

namespace App\Http\Controllers\Ppdb;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ppdb;
use App\Models\PpdbFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        // Ambil data PPDB atau buat baru jika belum ada (firstOrCreate)
        $ppdb = Ppdb::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nisn' => $user->nisn,
                'nama_lengkap' => $user->name,
                // Default value untuk field lain biar gak error saat create awal
                'tempat_lahir' => '-',
                'tanggal_lahir' => now(),
                'jenis_kelamin' => 'L',
                'alamat' => '-',
                'asal_sekolah' => '-'
            ]
        );
        
        // Load relasi file
        $ppdb->load('file');
        
        // Buat record file jika belum ada
        if (!$ppdb->file) {
            PpdbFile::create(['ppdb_id' => $ppdb->id]);
            $ppdb->load('file');
        }

        return view('siswa.dashboard', compact('ppdb'));
    }

    public function updateBiodata(Request $request)
    {
        $ppdb = Auth::user()->ppdb;
        
        if ($ppdb->is_locked) {
            return back()->with('error', 'Data sudah dikunci, tidak bisa diedit.');
        }

        $validated = $request->validate([
            'nama_lengkap' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'asal_sekolah' => 'required',
        ]);

        $ppdb->update($validated);
        return back()->with('success', 'Biodata berhasil disimpan.');
    }

    public function uploadFiles(Request $request)
    {
        $ppdb = Auth::user()->ppdb;
        if ($ppdb->is_locked) return back()->with('error', 'Data terkunci.');

        $request->validate([
            'kk' => 'nullable|mimes:jpg,png,pdf|max:2048',
            'pas_foto' => 'nullable|mimes:jpg,png,pdf|max:2048',
            'akte' => 'nullable|mimes:jpg,png,pdf|max:2048',
            'pkh' => 'nullable|mimes:jpg,png,pdf|max:2048',
            'kip' => 'nullable|mimes:jpg,png,pdf|max:2048',
        ]);

        $fileData = [];
        $files = ['kk', 'pas_foto', 'akte', 'pkh', 'kip'];

        foreach ($files as $file) {
            if ($request->hasFile($file)) {
                // Hapus file lama jika ada
                if ($ppdb->file && $ppdb->file->$file) {
                    Storage::disk('public')->delete($ppdb->file->$file);
                }
                $fileData[$file] = $request->file($file)->store('ppdb_uploads', 'public');
            }
        }

        $ppdb->file()->update($fileData);
        return back()->with('success', 'Berkas berhasil diupload.');
    }

    public function lockData()
    {
        $ppdb = Auth::user()->ppdb;
        
        // Validasi kelengkapan
        if (!$ppdb->file->kk || !$ppdb->file->pas_foto || !$ppdb->file->akte) {
            return back()->with('error', 'Harap lengkapi berkas wajib (KK, Foto, Akte) sebelum mengunci data.');
        }

        $ppdb->update(['is_locked' => true]);
        return back()->with('success', 'Data berhasil dikunci. Menunggu verifikasi admin.');
    }

    public function printLetter()
    {
        $ppdb = Auth::user()->ppdb;
        if ($ppdb->status !== 'approved') abort(403);

        $pdf = Pdf::loadView('siswa.surat_lulus', compact('ppdb'));
        return $pdf->download('Surat_Kelulusan_' . $ppdb->nisn . '.pdf');
    }
}
