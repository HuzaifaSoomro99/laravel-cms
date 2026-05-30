<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_name' => 'required|string',
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'status' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');


        // IMAGE UPLOAD
        if ($request->hasFile('image')) {

            $file = $request->file('image');
            $fileName = time() . '-' . $file->getClientOriginalName();

            $file->move(public_path('uploads/banners'), $fileName);

            $validated['image'] = 'uploads/banners/' . $fileName;
        }

        Banner::create($validated);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner created successfully');
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validate([
            'page_name' => 'required|string',
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'status' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            // old image delete
            if ($banner->image && File::exists(public_path($banner->image))) {
                File::delete(public_path($banner->image));
            }

            $file = $request->file('image');
            $fileName = time() . '-' . $file->getClientOriginalName();

            $file->move(public_path('uploads/banners'), $fileName);

            $validated['image'] = 'uploads/banners/' . $fileName;
        }

        $banner->update($validated);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner updated successfully');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        // delete image
        if ($banner->image && File::exists(public_path($banner->image))) {
            File::delete(public_path($banner->image));
        }

        $banner->delete();

        return back()->with('success', 'Banner deleted successfully');
    }
}