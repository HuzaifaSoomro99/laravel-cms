<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');
        // ICON UPLOAD
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $fileName = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('uploads/services'), $fileName);
            $validated['icon'] = 'uploads/services/' . $fileName;
        }

        // IMAGE UPLOAD
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('uploads/services'), $fileName);
            $validated['image'] = 'uploads/services/' . $fileName;
        }

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');

        // ICON UPDATE
        if ($request->hasFile('icon')) {

            if ($service->icon && File::exists(public_path($service->icon))) {
                File::delete(public_path($service->icon));
            }

            $file = $request->file('icon');
            $fileName = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('uploads/services'), $fileName);

            $validated['icon'] = 'uploads/services/' . $fileName;
        }

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            if ($service->image && File::exists(public_path($service->image))) {
                File::delete(public_path($service->image));
            }

            $file = $request->file('image');
            $fileName = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('uploads/services'), $fileName);

            $validated['image'] = 'uploads/services/' . $fileName;
        }

        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        if ($service->icon && File::exists(public_path($service->icon))) {
            File::delete(public_path($service->icon));
        }

        if ($service->image && File::exists(public_path($service->image))) {
            File::delete(public_path($service->image));
        }

        $service->delete();

        return back()->with('success', 'Service deleted successfully');
    }
}