<?php

namespace App\Http\Controllers;

use App\Models\MissionVision;
use Illuminate\Http\Request;

class MissionVisionController extends Controller
{
    public function index()
    {
        $items = MissionVision::all();
        return view('admin.mission-visions.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mission-visions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required',
            'title' => 'required',
            'description' => 'nullable',
            'status' => 'required',
        ]);
        $validated['status'] = $request->boolean('status');

        MissionVision::create($validated);

        return redirect()->route('admin.mission-visions.index')
            ->with('success', 'Saved Successfully');
    }

    public function edit($id)
    {
        $item = MissionVision::findOrFail($id);
        return view('admin.mission-visions.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = MissionVision::findOrFail($id);
        $validated = $request->validate([
            'type' => 'required',
            'title' => 'required',
            'description' => 'nullable',
            'status' => 'required',
        ]);
        $validated['status'] = $request->boolean('status');

        $item->update($validated);

        return redirect()->route('admin.mission-visions.index')
            ->with('success', 'Updated Successfully');
    }

    public function destroy($id)
    {
        MissionVision::destroy($id);

        return back()->with('success', 'Deleted');
    }
}