<?php

namespace App\Http\Controllers;

use App\Models\surat_keluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    public function index()
    {
        $surats = surat_keluar::with('user')->latest()->get();
        return view('surat_keluars.index', compact('surats'));
    }

    public function create()
    {
        return view('surat_keluars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pengirim' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        $path = $request->file('file')->store('surat_keluar', 'public');

        surat_keluar::create([
            'pengirim' => $request->pengirim,
            'file' => $path,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('surat-keluars.index')->with('success', 'Surat keluar berhasil ditambahkan!');
    }

    public function show(surat_keluar $surat_keluar)
    {
        return view('surat_keluars.show', compact('surat_keluar'));
    }

    public function edit(surat_keluar $surat_keluar)
    {
        return view('surat_keluars.edit', compact('surat_keluar'));
    }

    public function update(Request $request, surat_keluar $surat_keluar)
    {
        $request->validate([
            'pengirim' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        $data = ['pengirim' => $request->pengirim];

        if ($request->hasFile('file')) {
            if ($surat_keluar->file && Storage::disk('public')->exists($surat_keluar->file)) {
                Storage::disk('public')->delete($surat_keluar->file);
            }
            $data['file'] = $request->file('file')->store('surat_keluar', 'public');
        }

        $surat_keluar->update($data);

        return redirect()->route('surat-keluars.index')->with('success', 'Data surat keluar berhasil diperbarui!');
    }

    public function destroy(surat_keluar $surat_keluar)
    {
        if ($surat_keluar->file && Storage::disk('public')->exists($surat_keluar->file)) {
            Storage::disk('public')->delete($surat_keluar->file);
        }

        $surat_keluar->delete();

        return redirect()->route('surat-keluars.index')->with('success', 'Data surat keluar berhasil dihapus!');
    }
}
