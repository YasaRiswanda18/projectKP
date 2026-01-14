<?php

namespace App\Http\Controllers;

use App\Models\Grafik;
use Illuminate\Http\Request;

class GrafikController extends Controller
{
    public function index()
    {
        $grafiks = Grafik::orderBy('tanggal', 'asc')->get();

        // Data untuk chart
        $labels = $grafiks->pluck('tanggal')->map(fn($t) => date('d M', strtotime($t)));
        $pemasukan = $grafiks->pluck('pemasukan');
        $pengeluaran = $grafiks->pluck('pengeluaran');

        return view('grafik.index', compact('grafiks', 'labels', 'pemasukan', 'pengeluaran'));
    }

    public function create()
    {
        return view('grafik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'pemasukan' => 'required|integer|min:0',
            'pengeluaran' => 'required|integer|min:0',
            'keterangan' => 'nullable|string'
        ]);

        Grafik::create($request->all());
        return redirect()->route('grafik.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function show(Grafik $grafik)
    {
        return view('grafik.show', compact('grafik'));
    }

    public function edit(Grafik $grafik)
    {
        return view('grafik.edit', compact('grafik'));
    }

    public function update(Request $request, Grafik $grafik)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'pemasukan' => 'required|integer|min:0',
            'pengeluaran' => 'required|integer|min:0',
            'keterangan' => 'nullable|string'
        ]);

        $grafik->update($request->all());
        return redirect()->route('grafik.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Grafik $grafik)
    {
        $grafik->delete();
        return redirect()->route('grafik.index')->with('success', 'Data berhasil dihapus');
    }
}
