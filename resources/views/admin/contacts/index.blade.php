@extends('admin.layouts.app')

@section('title', 'Contacts')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">📩 Contact Messages</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($contacts as $contact)
                <tr>
                    <td>{{ $contact->id }}</td>

                    <td class="fw-semibold">{{ $contact->name }}</td>

                    <td>{{ $contact->email }}</td>

                    <td>{{ $contact->subject }}</td>

                    <td>
                        {{ \Illuminate\Support\Str::limit($contact->message, 50) }}
                    </td>

                    <td>
                        @if($contact->is_read)
                            <span class="badge bg-success">Read</span>
                        @else
                            <span class="badge bg-warning text-dark">Unread</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.contacts.show', $contact->id) }}" 
                           class="btn btn-sm btn-info">
                            View
                        </a>

                        <form action="{{ route('admin.contacts.destroy', $contact->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this message?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection