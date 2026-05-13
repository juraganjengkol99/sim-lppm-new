<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Pengguna;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Pengguna::with(['dosen.unitKerja'])->findOrFail(Auth::user()->id_pengguna);
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $rules = [
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:mst_pengguna,email,' . $user->id_pengguna . ',id_pengguna',
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
        ];

        // Tambahan rule jika Dosen
        if ($user->isDosen() && $user->id_dosen) {
            $rules['nidn'] = 'nullable|string|max:20';
            $rules['nip'] = 'nullable|string|max:20';
            $rules['sinta_id'] = 'nullable|string|max:50';
            $rules['scopus_id'] = 'nullable|string|max:50';
            $rules['google_scholar_id'] = 'nullable|string|max:100';
        }

        $request->validate($rules);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
        ];

        if ($request->filled('password')) {
            $data['password_hash'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            
            $file = $request->file('foto');
            $fileName = time() . '_' . $user->username . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('profile_photos', $fileName, 'public');
            $data['foto'] = $path;
        }

        $user->update($data);

        // Update tabel mst_dosen jika ada relasi
        if ($user->isDosen() && $user->id_dosen) {
            $user->dosen->update([
                'nidn' => $request->nidn,
                'nip' => $request->nip,
                'nama_lengkap' => $request->nama_lengkap, // Sync nama
                'sinta_id' => $request->sinta_id,
                'scopus_id' => $request->scopus_id,
                'google_scholar_id' => $request->google_scholar_id,
                'no_hp' => $request->no_hp,
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
