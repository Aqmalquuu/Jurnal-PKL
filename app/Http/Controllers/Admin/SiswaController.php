<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Dudi;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $siswa = Siswa::with(['user', 'pembimbing', 'kelas', 'dudi',])->get();
        return view('admin.users.siswa.index', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $kelas = Kelas::all();
        $dudi = Dudi::all();
        $pembimbing = User::where('role', 'pembimbing')->get();
        return view('admin.users.siswa.create', compact([
            'kelas',
            'dudi',
            'pembimbing'
        ]));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'nama_kelas' => 'required',
            'nama_dudi' => 'required',
            'nama_pembimbing' => 'required',
            'nis' => 'required|unique:siswas,nis',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'alamat' => 'required'
        ]);
        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'siswa'
            ]);

            Siswa::create([
                'id_user' => $user->id,
                'id_kelas' => $request->nama_kelas,
                'id_dudi' => $request->nama_dudi,
                'id_pembimbing' => $request->nama_pembimbing,
                'nis' => $request->nis,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat
            ]);
            DB::commit();
            return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa Berhasil Ditambah');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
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
    public function edit(Siswa $siswa)
    {
        //
        $kelas = Kelas::all();
        $dudi = Dudi::all();
        $pembimbing = User::where('role', 'pembimbing')->get();
        return view('admin.users.siswa.edit', compact([
            'kelas',
            'siswa',
            'dudi',
            'pembimbing'
        ]));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        //
        $user = User::findOrFail($siswa->id_user);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
            'nama_kelas' => 'required',
            'nama_dudi' => 'required',
            'nama_pembimbing' => 'required',
            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ]);


        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $user->password,
        ]);

        $siswa->update([
            'id_kelas' => $request->nama_kelas,
            'id_dudi' => $request->nama_dudi,
            'id_pembimbing' => $request->nama_pembimbing,
            'nis' => $request->nis,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Data User dan Siswa Berhasil Diedit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        //
        $user = User::find($siswa->id_user);
        $kegiatans = Kegiatan::where('id_siswa', $siswa->id)->get();
        foreach ($kegiatans as $kegiatan) {
            if ($kegiatan->dokumentasi) {
                Storage::disk('public')->delete($kegiatan->dokumentasi);
            }
        }
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }
        $user->delete();
        $siswa->delete();
        return redirect()->back()->with('success', 'Data Siswa dan User Berhasil Dihapus');
    }

    // profil siswa
    public function profileSiswa()
    {
        $siswa = Siswa::where('id_user', Auth::user()->id)->first();
        return view('siswa.profile.index', compact('siswa'));
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',

            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'alamat' => 'nullable',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg',
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $dataUser = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $user->password,
        ];

        $dataSiswa = [
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ];

        if ($request->hasFile('foto')) {
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $dataSiswa['foto'] = $request->file('foto')->store('profile', 'public');
        }

        $user->update($dataUser);
        $siswa->update($dataSiswa);
        return redirect()->route('siswa.profile')->with('success', 'Data User dan Siswa Berhasil Update');
    }

    public function siswa()
    {

        $siswa = Siswa::where('id_pembimbing',  Auth::user()->id)->get();
        return view('pembimbing.siswa.index', compact('siswa'));
    }

    public function siswaKegiatan($id)
    {
        //Ambil siswa berdasarkan ID dan Pastikan siswa tersebut memang dibimbing oleh pembimbing yang login
        $siswaId = Siswa::where('id', $id)->where('id_pembimbing', Auth::user()->id)->first();
        if (!$siswaId) {
            abort('403', 'Anda tidak memiliki akses untuk melihat kegiatan siswa ini. ');
        }

        $siswa = Siswa::findOrFail($id);
        $kegiatan = Kegiatan::where('id_siswa', $id)->orderBy('waktu_mulai', 'desc')->get();
        return view('pembimbing.siswa.kegiatan', compact('siswa', 'kegiatan'));
    }

    public function siswaKegiatanUpdate(Request $request, $id)
    {
        $kegiatan = Kegiatan::find($id);

        $request->validate([
            'catatan_pembimbing' => 'required',
        ]);

        $kegiatan->update([
            'catatan_pembimbing' => $request->catatan_pembimbing,
        ]);

        return back()->with('success', 'Catatan Berhasil ditambahkan');
    }

    public function siswaAbsensi($id)
    {
        $siswaId = Siswa::where('id', $id)->where('id_pembimbing', Auth::user()->id)->first();
        if (!$siswaId) {
            abort('403', 'Anda tidak memiliki akses untuk melihat Absensi siswa ini. ');
        }

        $siswa = Siswa::findOrFail($id);
        $absensi = Absensi::where('id_siswa', $id)->orderBy('tanggal', 'desc')->orderBy('tanggal', 'desc')->get();

        return view('pembimbing.siswa.absensi', compact('siswa', 'absensi'));
    }
}
