<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $pendaftarans = Pendaftaran::with(['peserta', 'jurusan'])
            ->when($status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);
            
        $pesertas = Peserta::with('jurusan')->get();
        $jurusans = Jurusan::all();
        
        // Buat mapping untuk auto-fill jurusan
        $pesertaJurusanMap = $pesertas->mapWithKeys(function($peserta) {
            return [$peserta->id => $peserta->jurusan_id ?? null];
        })->toJson();
        
        return view('pendaftaran.index', compact('pendaftarans', 'pesertas', 'jurusans', 'status', 'pesertaJurusanMap'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peserta_id' => 'required|exists:pesertas,id',
            'jurusan_id' => 'required|exists:jurusans,id',
            'tanggal_daftar' => 'required|date',
            'status' => 'required|in:Aktif,Selesai,Batal',
        ]);

        $jurusan = Jurusan::findOrFail($request->jurusan_id);
        $data = $request->only(['peserta_id', 'jurusan_id', 'tanggal_daftar', 'status']);
        $data['durasi'] = $jurusan->durasi;
        $data['biaya'] = $jurusan->biaya;

        Pendaftaran::create($data);

        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil dibuat!');
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'peserta_id' => 'required|exists:pesertas,id',
            'jurusan_id' => 'required|exists:jurusans,id',
            'tanggal_daftar' => 'required|date',
            'status' => 'required|in:Aktif,Selesai,Batal',
        ]);

        $jurusan = Jurusan::findOrFail($request->jurusan_id);
        $data = $request->only(['peserta_id', 'jurusan_id', 'tanggal_daftar', 'status']);
        $data['durasi'] = $jurusan->durasi;
        $data['biaya'] = $jurusan->biaya;

        $pendaftaran->update($data);

        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil diperbaharui!');
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        $pendaftaran->delete();
        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil dihapus!');
    }

    public function updateStatus(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'status' => 'required|in:Aktif,Selesai,Batal'
        ]);

        $pendaftaran->update(['status' => $request->status]);

        return redirect()->route('pendaftaran.index')->with('success', 'Status pendaftaran berhasil diubah!');
    }
}
