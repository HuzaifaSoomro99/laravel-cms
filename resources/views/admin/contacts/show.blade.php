@extends('admin.layouts.app')

@section('title', 'Contact Detail')

@section('content')

<div class="mb-4">
    <h4>📨 Contact Detail</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Name:</strong>
                <p class="mb-0">{{ $contact->name }}</p>
            </div>

            <div class="col-md-6">
                <strong>Email:</strong>
                <p class="mb-0">{{ $contact->email }}</p>
            </div>
        </div>

        <div class="mb-3">
            <strong>Subject:</strong>
            <p class="mb-0">{{ $contact->subject }}</p>
        </div>

        <div class="mb-3">
            <strong>Message:</strong>
            <div class="p-3 bg-light rounded">
                {{ $contact->message }}
            </div>
        </div>

        <div class="mb-4">
            <strong>Status:</strong>
            @if($contact->is_read)
                <span class="badge bg-success">Read</span>
            @else
                <span class="badge bg-warning text-dark">Unread</span>
            @endif
        </div>

        <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
            ← Back
        </a>

    </div>
</div>

@endsection