@extends('admin.layouts.app')

@section('title', 'Services')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">📌 Services</h4>

    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        + Add Service
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Icon</th>
                    <th>Image</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($services as $service)
                <tr>

                    <td>{{ $service->id }}</td>

                    <td class="fw-semibold">{{ $service->title }}</td>

                    <td>{{ \Illuminate\Support\Str::limit($service->description, 50) }}</td>

                    <td>
                        @if($service->icon)
                            <img src="{{ asset($service->icon) }}" width="40">
                        @endif
                    </td>

                    <td>
                        @if($service->image)
                            <img src="{{ asset($service->image) }}" width="40">
                        @endif
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $service->order }}
                        </span>
                    </td>

                    <td>
                        @if($service->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.services.edit', $service->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.services.destroy', $service->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this service?')">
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