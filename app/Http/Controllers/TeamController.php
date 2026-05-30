<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::orderBy('order')->get();
        return view('admin.teams.index', compact('teams'));
    }

    public function create()
    {
        return view('admin.teams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');

        // Image Upload
        if ($request->hasFile('image')) {

            $file = $request->file('image');
            $fileName = time() . '-' . $file->getClientOriginalName();

            $file->move(public_path('uploads/teams'), $fileName);

            $validated['image'] = 'uploads/teams/' . $fileName;
        }

        Team::create($validated);

        return redirect()->route('admin.teams.index')
            ->with('success', 'Team member created successfully');
    }

    public function edit(Team $team)
    {
        return view('admin.teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['status'] = $request->boolean('status');

        // Image Update
        if ($request->hasFile('image')) {

            // delete old image
            if ($team->image && File::exists(public_path($team->image))) {
                File::delete(public_path($team->image));
            }

            $file = $request->file('image');
            $fileName = time() . '-' . $file->getClientOriginalName();

            $file->move(public_path('uploads/teams'), $fileName);

            $validated['image'] = 'uploads/teams/' . $fileName;
        }

        $team->update($validated);

        return redirect()->route('admin.teams.index')
            ->with('success', 'Team updated successfully');
    }

    public function destroy(Team $team)
    {
        // delete image
        if ($team->image && File::exists(public_path($team->image))) {
            File::delete(public_path($team->image));
        }

        $team->delete();

        return back()->with('success', 'Team member deleted successfully');
    }
}