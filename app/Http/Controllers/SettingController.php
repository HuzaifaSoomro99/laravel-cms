<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function create()
    {
        return view('admin.settings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'starting_day' => 'nullable|string',
            'ending_day' => 'nullable|string',
            'on_timing' => 'nullable',
            'off_timing' => 'nullable',
            'footer_text' => 'nullable|string',
            'facebook' => 'nullable|string',
            'linkedin' => 'nullable|string',
            'twitter' => 'nullable|string',
            'instagram' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);


        // LOGO UPLOAD
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/settings'), $fileName);

            $validated['logo'] = 'uploads/settings/'.$fileName;
        }
        // FIX FACEBOOK / LINKEDIN / TWITTER / INSTAGRAM
        foreach (['facebook', 'linkedin', 'twitter', 'instagram'] as $field) {
            if (!empty($validated[$field]) && !Str::startsWith($validated[$field], 'http')) {
                $validated[$field] = 'https://' . $validated[$field];
            }
        }

           $setting = Setting::first();

            if ($setting) {
                $setting->update($validated);
            } else {
                Setting::create($validated);
            }
        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings saved successfully');
    }

    public function edit($id)
    {
        $setting = Setting::findOrFail($id);
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request, $id)
    {
        $setting = Setting::findOrFail($id);

        $validated = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'starting_day' => 'nullable|string',
            'ending_day' => 'nullable|string',
            'on_timing' => 'nullable',
            'off_timing' => 'nullable',
            'footer_text' => 'nullable|string',
            'facebook' => 'nullable|string',
            'linkedin' => 'nullable|string',
            'twitter' => 'nullable|string',
            'instagram' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($setting->logo && File::exists(public_path($setting->logo))) {
                File::delete(public_path($setting->logo));
            }

            $file = $request->file('logo');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/settings'), $fileName);

            $validated['logo'] = 'uploads/settings/'.$fileName;
        }

        foreach (['facebook', 'linkedin', 'twitter', 'instagram'] as $field) {
            if (!empty($validated[$field]) && !Str::startsWith($validated[$field], 'http')) {
                $validated[$field] = 'https://' . $validated[$field];
            }
        }
        $setting->update($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully');
    }

    public function destroy($id)
    {
        $setting = Setting::findOrFail($id);

        if ($setting->logo && File::exists(public_path($setting->logo))) {
            File::delete(public_path($setting->logo));
        }

        $setting->delete();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings deleted successfully');
    }
}