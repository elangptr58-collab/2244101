<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        return Banner::orderBy('order_index')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:255',
            'image_url' => 'required|string|max:255',
            'link_url' => 'nullable|string|max:255',
            'position' => 'required|in:top,sidebar,footer,popup',
            'order_index' => 'nullable|integer',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        return Banner::create($data);
    }

    public function show(Banner $banner)
    {
        return $banner;
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title' => 'string|max:150',
            'subtitle' => 'nullable|string|max:255',
            'image_url' => 'string|max:255',
            'link_url' => 'nullable|string|max:255',
            'position' => 'in:top,sidebar,footer,popup',
            'order_index' => 'nullable|integer',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $banner->update($data);

        return $banner;
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return response()->json(['message' => 'Banner deleted']);
}
}
