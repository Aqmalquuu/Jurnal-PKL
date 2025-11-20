<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dudi;
use Illuminate\Http\Request;

class DudiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $dudi = Dudi::all();
        return view('admin.dudi.index', compact('dudi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.dudi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'nama_dudi' => 'required|unique:dudis,nama_dudi',
            'bidang_usaha' => 'required|string',
            'alamat' => 'required|string',
            'nama_direktur' => 'required|string',
            'nama_pembimbing' => 'required|string',
            'kontak' => 'required|string',
        ]);

        $dudi = new Dudi();
        $dudi->nama_dudi = $data['nama_dudi'];
        $dudi->bidang_usaha = $data['bidang_usaha'];
        $dudi->alamat = $data['alamat'];
        $dudi->nama_direktur = $data['nama_direktur'];
        $dudi->nama_pembimbing = $data['nama_pembimbing'];
        $dudi->kontak = $data['kontak'];
        $dudi->save();

        return redirect()->route('admin.dudi.index')->with('success', 'Data Dunia Industri Berhasil Ditambah');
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
    public function edit(Dudi $dudi)
    {
        //
        return view('admin.dudi.edit', compact('dudi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dudi $dudi)
    {
        //
        $data = $request->validate([
            'nama_dudi' => 'required|unique:dudis,nama_dudi,'. $dudi->id,
            'bidang_usaha' => 'required',
            'alamat' => 'required',
            'nama_direktur' => 'required',
            'nama_pembimbing' => 'required',
            'kontak' => 'required',
        ]);

        $dudi->nama_dudi = $data['nama_dudi'];
        $dudi->bidang_usaha = $data['bidang_usaha'];
        $dudi->alamat = $data['alamat'];
        $dudi->nama_direktur = $data['nama_direktur'];
        $dudi->nama_pembimbing = $data['nama_pembimbing'];
        $dudi->kontak = $data['kontak'];
        $dudi->update();

        return redirect()->route('admin.dudi.index')->with('success', 'Data Dunia Industri Berhasil Diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dudi $dudi)
    {
        //
        if($dudi->siswa()->count() > 0){
            return redirect()->route('admin.dudi.index')->with('error','Dudi tidak bisa dihapus karena memiliki siswa.');
        }
        $dudi->delete();
        return redirect()->back()->with('success', 'Data Dudi Berhasil Dihapus');
    }
}
