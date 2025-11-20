<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function kegiatan()
    {
        $kegiatan = Kegiatan::with(['siswa'])->orderBy('waktu_mulai', 'desc')->get();
        return view('admin.kegiatan.kegiatan', compact('kegiatan'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $kegiatan = Kegiatan::where('id_siswa', Auth::user()->siswa->id)->orderBy('waktu_mulai', 'desc')->get();
        return view('siswa.kegiatan.index', compact('kegiatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('siswa.kegiatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required|after_or_equal:waktu_mulai',
            'kegiatan' => 'required|string',
            'dokumentasi' => 'required|image|mimes:jpg,png,jpeg'
        ]);

        $gambar = $request->file('dokumentasi')->store('kegiatan', 'public');

        // Ambil tanggal dari waktu_mulai
        $tanggal = \Carbon\Carbon::parse($request->waktu_mulai)->toDateString();

        Kegiatan::create([
            'id_siswa' => Auth::user()->siswa->id,
            'tanggal' => $tanggal,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'kegiatan' => $request->kegiatan,
            'dokumentasi' => $gambar,
        ]);

        return redirect()->route('siswa.kegiatan.index')->with('success', 'Kegiatan Berhasil Ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kegiatan $kegiatan)
    {
        //
        return view('siswa.kegiatan.edit', compact('kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kegiatan $kegiatan)
    {
        //
        $request->validate([
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required|after_or_equal:waktu_mulai',
            'kegiatan' => 'required|string',
            'dokumentasi' => 'nullable|image|mimes:jpg,png,jpeg'
        ]);
        // Ambil tanggal dari waktu_mulai
        $tanggal = \Carbon\Carbon::parse($request->waktu_mulai)->toDateString();

        $data = [
            'tanggal' => $tanggal, 
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'kegiatan' => $request->kegiatan,
        ];

        if ($request->hasFile('dokumentasi')) {
            if ($kegiatan->dokumentasi && Storage::disk('public')->exists($kegiatan->dokumentasi)) {
                Storage::disk('public')->delete($kegiatan->dokumentasi);
            }
            $data['dokumentasi'] = $request->file('dokumentasi')->store('kegiatan', 'public');
        }
        $kegiatan->update($data);
        return redirect()->route('siswa.kegiatan.index')->with('success', 'Data Berhasil Diupdate!');
    }

    /**
     * Remove the specified resource from storage. 
     */
    public function destroy(Kegiatan $kegiatan)
    {
        //
        if ($kegiatan->dokumentasi) {
            Storage::disk('public')->delete($kegiatan->dokumentasi);
        }
        $kegiatan->delete();
        return redirect()->route('siswa.kegiatan.index')->with('success', 'Data Kegiatan Berhasil Dihapus!');
    }
}
