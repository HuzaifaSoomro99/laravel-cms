@extends('admin.layouts.app')

@section('title', 'Testimonials')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">⭐ Testimonials</h4>

    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
        + Add Testimonial
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Message</th>
                    <th>Image</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($testimonials as $testimonial)
                <tr>

                    <td>{{ $testimonial->id }}</td>

                    <td class="fw-semibold">{{ $testimonial->name }}</td>

                    <td>{{ $testimonial->position }}</td>

                    <td>{{ \Illuminate\Support\Str::limit($testimonial->message, 50) }}</td>

                    <td>
                        @if($testimonial->image)
                            <img src="{{ asset($testimonial->image) }}" width="40">
                        @endif
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $testimonial->rating }}
                        </span>
                    </td>

                    <td>
                        @if($testimonial->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this testimonial?')">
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