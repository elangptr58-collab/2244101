<?php

namespace App\Http\Controllers;

use App\Models\SettingSeo;
use Illuminate\Http\Request;

class SettingSeoController extends Controller
{
    public function index()
    {
        $seo = SettingSeo::first();
        return view('admin.setting_seo.index', compact('seo'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'meta_title' => 'nullable|string|max:150',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'robots' => 'nullable|string|max:50',
        ]);

        $seo = SettingSeo::first();
        if (!$seo) {
            $seo = new SettingSeo();
        }

        $seo->update($request->only([
            'meta_title',
            'meta_description',
            'meta_keywords',
            'robots',
        ]));

        return redirect()->back()->with('success', 'Pengaturan SEO berhasil disimpan.');
    }
}
