<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('admin.contacts.index', compact('contacts'));
    }

    // USER FORM STORE (Frontend use)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success',
            'Thank you for contacting us. We have received your message and will get back to you shortly.'
        );
    }

    public function show($id)
    {
        $contact = Contact::findOrFail($id);

        $contact->update(['is_read' => 1]);

        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();

        return back()->with('success', 'Contact deleted successfully');
    }
}