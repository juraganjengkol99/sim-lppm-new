<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LandingSettingController extends Controller
{
    public function index()
    {
        $pengaturan = \App\Models\Pengaturan::first();
        return view('admin.cms.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $pengaturan = \App\Models\Pengaturan::first();
        if (!$pengaturan) {
            $pengaturan = new \App\Models\Pengaturan();
        }

        $request->validate([
            'bg_landing_page' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'video_url' => 'nullable|url|max:500',
        ]);

        if ($request->hasFile('bg_landing_page')) {
            if ($pengaturan->bg_landing_page && \Storage::exists('public/' . $pengaturan->bg_landing_page)) {
                \Storage::delete('public/' . $pengaturan->bg_landing_page);
            }
            $pengaturan->bg_landing_page = $request->file('bg_landing_page')->store('pengaturan', 'public');
        }

        $pengaturan->video_url = $request->video_url;
        $pengaturan->save();

        return redirect()->route('admin.cms.pengaturan.index')->with('success', 'Pengaturan Landing Page berhasil disimpan.');
    }
}
