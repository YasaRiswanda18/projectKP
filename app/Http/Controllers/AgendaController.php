<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::orderBy('tanggal', 'desc')->orderBy('waktu', 'asc')->get();
        return view('agenda.index', compact('agendas'));
    }

    public function create()
    {
        return view('agenda.create');
    }

    public function store(Request $request)
    {
        try {
            // Validation
            $request->validate([
                'hari' => 'required',
                'tanggal' => 'required|date',
                'waktu_mulai' => 'required',
                'kegiatan' => 'required|min:3',
            ], [
                'hari.required' => 'Pilih hari terlebih dahulu',
                'tanggal.required' => 'Tanggal harus diisi',
                'tanggal.date' => 'Format tanggal tidak valid',
                'waktu_mulai.required' => 'Waktu mulai harus diisi',
                'kegiatan.required' => 'Kegiatan harus diisi',
                'kegiatan.min' => 'Kegiatan minimal 3 karakter',
            ]);

            // Process lokasi
            $lokasi = $request->lokasi;
            if ($request->lokasi === 'custom') {
                if (empty($request->lokasi_custom)) {
                    return redirect()->back()
                                   ->withInput()
                                   ->withErrors(['lokasi_custom' => 'Lokasi custom harus diisi']);
                }
                $lokasi = $request->lokasi_custom;
            } elseif (empty($request->lokasi)) {
                return redirect()->back()
                               ->withInput()
                               ->withErrors(['lokasi' => 'Pilih lokasi terlebih dahulu']);
            }

            // Process waktu - FIXED: Store as string instead of TIME format
            $waktu = $request->waktu_mulai;
            if ($request->waktu_selesai && $request->waktu_selesai !== '') {
                $waktu = $request->waktu_mulai . ' - ' . $request->waktu_selesai;
            }

            // Create agenda with proper data types
            $agenda = Agenda::create([
                'tanggal' => $request->tanggal,
                'waktu' => $waktu, // This will be stored as VARCHAR now
                'lokasi' => $lokasi,
                'kegiatan' => $request->kegiatan,
                'keterangan' => $request->keterangan ?? null,
            ]);

            if ($agenda) {
                return redirect()->route('agenda.index')
                               ->with('success', '🎉 Agenda berhasil ditambahkan!');
            } else {
                throw new \Exception('Gagal menyimpan data ke database');
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                           ->withErrors($e->validator)
                           ->withInput()
                           ->with('error', 'Ada kesalahan dalam pengisian form. Periksa kembali!');
                           
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Agenda $agenda)
    {
        return view('agenda.show', compact('agenda'));
    }

    public function edit(Agenda $agenda)
    {
        // Extract day from date for dropdown
        $agenda->hari = Carbon::parse($agenda->tanggal)->translatedFormat('l');
        
        // Extract time parts if combined format
        if (strpos($agenda->waktu, ' - ') !== false) {
            $waktuParts = explode(' - ', $agenda->waktu);
            $agenda->waktu_mulai = $waktuParts[0];
            $agenda->waktu_selesai = $waktuParts[1] ?? '';
        } else {
            $agenda->waktu_mulai = $agenda->waktu;
            $agenda->waktu_selesai = '';
        }

        return view('agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        try {
            // Validation
            $request->validate([
                'hari' => 'required',
                'tanggal' => 'required|date',
                'waktu_mulai' => 'required',
                'kegiatan' => 'required|min:3',
            ]);

            // Process lokasi
            $lokasi = $request->lokasi;
            if ($request->lokasi === 'custom') {
                if (empty($request->lokasi_custom)) {
                    return redirect()->back()
                                   ->withInput()
                                   ->withErrors(['lokasi_custom' => 'Lokasi custom harus diisi']);
                }
                $lokasi = $request->lokasi_custom;
            }

            // Process waktu
            $waktu = $request->waktu_mulai;
            if ($request->waktu_selesai && $request->waktu_selesai !== '') {
                $waktu = $request->waktu_mulai . ' - ' . $request->waktu_selesai;
            }

            // Update data
            $updated = $agenda->update([
                'tanggal' => $request->tanggal,
                'waktu' => $waktu,
                'lokasi' => $lokasi,
                'kegiatan' => $request->kegiatan,
                'keterangan' => $request->keterangan ?? null,
            ]);

            if ($updated) {
                return redirect()->route('agenda.index')
                               ->with('success', '✅ Agenda berhasil diupdate!');
            } else {
                throw new \Exception('Gagal mengupdate data');
            }

        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Agenda $agenda)
    {
        try {
            $kegiatan = $agenda->kegiatan;
            $deleted = $agenda->delete();
            
            if ($deleted) {
                return redirect()->route('agenda.index')
                               ->with('success', "🗑️ Agenda '{$kegiatan}' berhasil dihapus!");
            } else {
                throw new \Exception('Gagal menghapus data');
            }
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
