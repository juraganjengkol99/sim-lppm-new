<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();
        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_aplikasi' => 'required|string|max:100',
            'nama_institusi' => 'required|string|max:200',
            'email_kontak' => 'nullable|email|max:150',
            'no_telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'logo_aplikasi' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png,jpg,svg|max:1024',
            'versi_aplikasi' => 'nullable|string|max:20',
            'footer_text' => 'nullable|string',
            'warna_primer' => 'required|string|max:20',
            'warna_sekunder' => 'required|string|max:20',
            'warna_aksen' => 'required|string|max:20',
            'warna_sidebar' => 'required|string|max:20',
        ]);

        $pengaturan = Pengaturan::first();
        $data = $request->except(['logo_aplikasi', 'favicon']);

        if ($request->hasFile('logo_aplikasi')) {
            if ($pengaturan->logo_aplikasi) {
                Storage::disk('public')->delete($pengaturan->logo_aplikasi);
            }
            $data['logo_aplikasi'] = $request->file('logo_aplikasi')->store('pengaturan', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($pengaturan->favicon) {
                Storage::disk('public')->delete($pengaturan->favicon);
            }
            $data['favicon'] = $request->file('favicon')->store('pengaturan', 'public');
        }

        $pengaturan->update($data);

        return redirect()->back()->with('success', 'Pengaturan aplikasi berhasil diperbarui.');
    }
}
