<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::where('id_pengguna', Auth::user()->id_pengguna)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Mark semua yang belum dibaca jadi tampak setelah user buka halaman ini
        return view('notifikasi.index', compact('notifikasi'));
    }

    public function markRead($id)
    {
        Notifikasi::where('id', $id)
            ->where('id_pengguna', Auth::user()->id_pengguna)
            ->update(['is_read' => true]);

        return back();
    }

    public function markAllRead()
    {
        Notifikasi::where('id_pengguna', Auth::user()->id_pengguna)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
