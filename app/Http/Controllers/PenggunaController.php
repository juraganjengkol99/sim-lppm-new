<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Dosen;
use App\Models\UnitKerja;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengguna::with(['dosen', 'mahasiswa', 'unitKerja']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        $penggunas = $query->orderBy('role')->orderBy('nama_lengkap')->paginate(10);
        
        return view('master.pengguna.index', compact('penggunas'));
    }

    public function create()
    {
        $dosens = Dosen::where('is_aktif', true)->orderBy('nama_lengkap')->get();
        $unitKerjas = UnitKerja::where('is_aktif', true)->orderBy('nama_unit')->get();
        $mahasiswas = Mahasiswa::where('is_aktif', true)->orderBy('nama_lengkap')->get();
        return view('master.pengguna.create', compact('dosens', 'unitKerjas', 'mahasiswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username'     => 'required|string|max:50|unique:mst_pengguna,username',
            'email'        => 'required|email|max:150|unique:mst_pengguna,email',
            'nama_lengkap' => 'required|string|max:150',
            'role'         => 'required|in:ADMIN,OPERATOR,DOSEN,REVIEWER,MAHASISWA,KEUANGAN,PIMPINAN',
            'password'     => 'required|string|min:6|confirmed',
            'id_dosen'     => 'nullable|exists:mst_dosen,id_dosen',
            'id_mahasiswa' => 'nullable|exists:mst_mahasiswa,id_mahasiswa',
            'id_unit'      => 'nullable|exists:mst_unit_kerja,id_unit',
            'is_aktif'     => 'boolean'
        ]);

        $data = $request->except(['password', 'password_confirmation']);
        $data['password_hash'] = Hash::make($request->password);
        $data['is_aktif'] = $request->has('is_aktif') ? true : false;

        Pengguna::create($data);

        return redirect()->route('master.pengguna.index')
                         ->with('success', 'Akun Pengguna berhasil dibuat.');
    }

    public function edit(Pengguna $pengguna)
    {
        $dosens = Dosen::where('is_aktif', true)->orderBy('nama_lengkap')->get();
        $unitKerjas = UnitKerja::where('is_aktif', true)->orderBy('nama_unit')->get();
        $mahasiswas = Mahasiswa::where('is_aktif', true)->orderBy('nama_lengkap')->get();
        return view('master.pengguna.edit', compact('pengguna', 'dosens', 'unitKerjas', 'mahasiswas'));
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        $request->validate([
            'username'     => 'required|string|max:50|unique:mst_pengguna,username,' . $pengguna->id_pengguna . ',id_pengguna',
            'email'        => 'required|email|max:150|unique:mst_pengguna,email,' . $pengguna->id_pengguna . ',id_pengguna',
            'nama_lengkap' => 'required|string|max:150',
            'role'         => 'required|in:ADMIN,OPERATOR,DOSEN,REVIEWER,MAHASISWA,KEUANGAN,PIMPINAN',
            'id_dosen'     => 'nullable|exists:mst_dosen,id_dosen',
            'id_mahasiswa' => 'nullable|exists:mst_mahasiswa,id_mahasiswa',
            'id_unit'      => 'nullable|exists:mst_unit_kerja,id_unit',
            'is_aktif'     => 'boolean'
        ]);

        $data = $request->except(['password']); // Password diubah via reset
        $data['is_aktif'] = $request->has('is_aktif') ? true : false;

        $pengguna->update($data);

        return redirect()->route('master.pengguna.index')
                         ->with('success', 'Akun Pengguna berhasil diperbarui.');
    }

    public function resetPassword(Request $request, Pengguna $pengguna)
    {
        // Fitur reset password ke default "FICT2024"
        $pengguna->update([
            'password_hash' => Hash::make('FICT2024')
        ]);

        return redirect()->route('master.pengguna.index')
                         ->with('success', "Password untuk pengguna {$pengguna->username} berhasil di-reset menjadi 'FICT2024'.");
    }

    public function destroy(Pengguna $pengguna)
    {
        // Jangan biarkan admin menghapus dirinya sendiri
        if (auth()->id() == $pengguna->id_pengguna) {
            return redirect()->route('master.pengguna.index')
                             ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        try {
            $pengguna->delete();
            return redirect()->route('master.pengguna.index')
                             ->with('success', 'Akun Pengguna berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.pengguna.index')
                             ->with('error', 'Gagal menghapus! Akun ini mungkin sedang digunakan.');
        }
    }
}
