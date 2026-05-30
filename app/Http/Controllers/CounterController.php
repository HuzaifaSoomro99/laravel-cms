<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CounterController extends Controller
{
    public function index()
    {
        $counters = Counter::orderBy('order')->get();
        return view('admin.counters.index', compact('counters'));
    }

    public function create()
    {
        return view('admin.counters.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'value' => 'required',
            'order' => 'nullable|integer',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');

        // Image Upload
        if ($request->hasFile('icon')) {

            $file = $request->file('icon');
            $fileName = time() . '-' . $file->getClientOriginalName();

            $file->move(public_path('uploads/counters'), $fileName);

            $validated['icon'] = 'uploads/counters/' . $fileName;
        }

        Counter::create($validated);

        return redirect()->route('admin.counters.index')
            ->with('success', 'Record created successfully');
    }

    public function edit($id)
    {
        $counter = Counter::findOrFail($id);
        return view('admin.counters.edit', compact('counter'));
    }

    public function update(Request $request, $id)
    {
        $counter = Counter::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required',
            'value' => 'required',
            'order' => 'nullable|integer',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');

        // Image Update
        if ($request->hasFile('icon')) {

            if ($counter->icon && File::exists(public_path($counter->icon))) {
                File::delete(public_path($counter->icon));
            }

            $file = $request->file('icon');
            $fileName = time() . '-' . $file->getClientOriginalName();

            $file->move(public_path('uploads/counters'), $fileName);

            $validated['icon'] = 'uploads/counters/' . $fileName;
        }

        $counter->update($validated);

        return redirect()->route('admin.counters.index')
            ->with('success', 'Record updated successfully');
    }

    public function destroy($id)
    {
        $counter = Counter::findOrFail($id);

        if ($counter->icon && File::exists(public_path($counter->icon))) {
            File::delete(public_path($counter->icon));
        }

        $counter->delete();

        return back()->with('success', 'Record Deleted Successfully');
    }
}