<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Symfony\Component\Clock\now;

class AbsensiController extends Controller
{
    public function absensi()
    {
        $absensi = Absensi::with(['siswa'])->orderBy('tanggal', 'desc')->get();
        return view('admin.absensi.absensi', compact('absensi'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $absensi = Absensi::where('id_siswa', Auth::user()->siswa->id)->orderBy('tanggal', 'desc')->get();
        return view('siswa.absensi.index', compact('absensi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 
        $request->validate([
            'status' => 'required',
            'keterangan' => 'required_if:status,izin,sakit,libur',
        ]);

        //ambil tanggal hari ini
        $today = Carbon::today();

        //cegah absen 2x dalam 1 hari
        if (Absensi::where('id_siswa', Auth::user()->siswa->id)->where('tanggal', $today)->exists()) {
            return back()->with('error', 'Siswa sudah absen hari ini.');
        }

        // Cek absensi Terakhir
        $lastAbsensi = Absensi::where('id_siswa', Auth::user()->siswa->id)->orderBy('tanggal', 'desc')->first();

        // Isi otomasi Alpa untuk hari bolong (skip weekend)
        if ($lastAbsensi) {
            // mulai dari H+1
            $nextDate = Carbon::parse($lastAbsensi->tanggal)->addDay();

            //selama < hari ini (tanggal terakhir absen)
            while ($nextDate->lt($today)) {
                if (!in_array($nextDate->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY])) {
                    Absensi::create([
                        'id_siswa' => Auth::user()->siswa->id,
                        'tanggal' => $nextDate->toDateString(),
                        'status' => 'alpa',
                        'keterangan' => 'Tidak melakukan absensi',
                    ]);
                }

                // maju ke hari berikutnya
                $nextDate->addDay();
            }
        }

        // Simpan absen masuk
        Absensi::create([
            'id_siswa' => Auth::user()->siswa->id,
            'tanggal' => $today,
            'waktu_masuk' => $request->status == 'hadir' ? now()->format('H:i:s') : null,
            'status' => $request->status,
            'keterangan' => $request->status == 'hadir' ? null : $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Absensi Masuk berhasil');
    }
 
    public function absensiPulang($id)
    {
        $absensi = Absensi::findOrFail($id);

        // Cegah absen pulang dua kali
        if ($absensi->status != 'hadir') {
            return back()->with('error', 'Absensi pulang hanya untuk siswa yang hadir.');
        }

        if ($absensi->waktu_keluar !== null) {
            return back()->with('error', 'Sudah absen pulang sebelumnya.');
        }

        // Update waktu keluar otomatis
        $absensi->update([
            'waktu_keluar' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Absensi pulang berhasil disimpan.');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
