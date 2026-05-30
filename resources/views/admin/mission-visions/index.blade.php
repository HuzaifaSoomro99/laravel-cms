@extends('admin.layouts.app')

@section('title', 'Mission / Vision')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">📌 Mission / Vision</h4>

    <a href="{{ route('admin.mission-visions.create') }}" class="btn btn-primary">
        + Add New
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Type</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($items as $mission)
                <tr>

                    <td>{{ $mission->id }}</td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ $mission->type }}
                        </span>
                    </td>

                    <td class="fw-semibold">
                        {{ $mission->title }}
                    </td>

                    <td>
                        {{ \Illuminate\Support\Str::limit($mission->description, 60) }}
                    </td>

                    <td>
                        @if($mission->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.mission-visions.edit', $mission->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.mission-visions.destroy', $mission->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this item?')">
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