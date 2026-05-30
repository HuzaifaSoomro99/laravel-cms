<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'banner_title' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');

        // Banner Image Upload
        if ($request->hasFile('banner_image')) {

            $file = $request->file('banner_image');
            $fileName = time() . '-' . $file->getClientOriginalName();

            $file->move(public_path('uploads/pages'), $fileName);

            $validated['banner_image'] = 'uploads/pages/' . $fileName;
        }

        Page::create($validated);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page created successfully');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'banner_title' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');

        // Banner Image Update
        if ($request->hasFile('banner_image')) {

            // delete old image
            if ($page->banner_image && File::exists(public_path($page->banner_image))) {
                File::delete(public_path($page->banner_image));
            }

            $file = $request->file('banner_image');
            $fileName = time() . '-' . $file->getClientOriginalName();

            $file->move(public_path('uploads/pages'), $fileName);

            $validated['banner_image'] = 'uploads/pages/' . $fileName;
        }

        $page->update($validated);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page updated successfully');
    }

    public function destroy(Page $page)
    {
        // delete image
        if ($page->banner_image && File::exists(public_path($page->banner_image))) {
            File::delete(public_path($page->banner_image));
        }

        $page->delete();

        return back()->with('success', 'Page deleted successfully');
    }
}