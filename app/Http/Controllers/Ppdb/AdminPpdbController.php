<?php

namespace App\Http\Controllers\Ppdb;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ppdb;

class AdminPpdbController extends Controller
{
    public function index()
    {
        $pendaftar = Ppdb::with('user')->latest()->get();
        
        // Statistik untuk Chart
        $stats = [
            'total' => $pendaftar->count(),
            'approved' => $pendaftar->where('status', 'approved')->count(),
            'rejected' => $pendaftar->where('status', 'rejected')->count(),
            'pending' => $pendaftar->where('status', 'pending')->count(),
        ];

        return view('admin.ppdb.index', compact('pendaftar', 'stats'));
    }

    public function show($id)
    {
        $ppdb = Ppdb::with('file', 'user')->findOrFail($id);
        return view('admin.ppdb.show', compact('ppdb'));
    }

    public function verify(Request $request, $id)
    {
        $ppdb = Ppdb::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'message' => 'nullable|string'
        ]);

        $ppdb->update([
            'status' => $request->status,
            'message' => $request->message
        ]);

        return redirect()->route('admin.ppdb.index')->with('success', 'Status pendaftar diperbarui.');
    }
}
