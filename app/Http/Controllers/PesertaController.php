<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $pesertas = Peserta::with('jurusan')
            ->when($search, function($query, $search) {
                return $query->where('nama', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);
            
        $jurusans = Jurusan::all();
        return view('peserta.index', compact('pesertas', 'jurusans', 'search'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'jurusan_id' => 'required|exists:jurusans,id',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);


        Peserta::create($request->all());

        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil ditambahkan!');
    }

    public function update(Request $request, Peserta $peserta)
    {

        $request->validate([
            'jurusan_id' => 'required|exists:jurusans,id',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);


        $peserta->update($request->all());

        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil diperbaharui!');
    }

    public function destroy(Peserta $peserta)
    {
        $peserta->delete();
        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil dihapus secara permanen!');
    }
}
