<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
class SuratController extends Controller
{
    public function index()
    {
        $surats = Surat::with('user')->latest()->paginate(10);
        return view('surats.index', compact('surats'));
    }

    public function create()
    {
        return view('surats.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'required|unique:surats',
            'perihal' => 'required',
            'tujuan' => 'required',
            'isi_surat' => 'required',
        ]);

        Surat::create([
            'nomor_surat' => $request->nomor_surat,
            'perihal' => $request->perihal,
            'tujuan' => $request->tujuan,
            'isi_surat' => $request->isi_surat,
            'user_id' => Auth::id(),
        ]);
        // 'user_id' => Auth::id(),

        return redirect()->route('surats.index')->with('success', 'Surat berhasil dibuat.');
    }

    public function show(Surat $surat)
    {
        return view('surats.show', compact('surat'));
    }

    public function edit(Surat $surat)
    {
        return view('surats.edit', compact('surat'));
    }

    public function update(Request $request, Surat $surat)
    {
        $request->validate([
            'perihal' => 'required',
            'tujuan' => 'required',
            'isi_surat' => 'required',
        ]);

        $surat->update($request->only(['perihal', 'tujuan', 'isi_surat']));

        return redirect()->route('surats.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Surat $surat)
    {
        $surat->delete();
        return redirect()->route('surats.index')->with('success', 'Surat dihapus.');
    }

    public function pdf(Surat $surat)
    {
        $pdf = Pdf::loadView('surats.pdf', compact('surat'))
            ->setPaper('A4', 'portrait');

        $filename = 'Surat-' . $surat->nomor_surat . '.pdf';
        return $pdf->download($filename);
    }
}
