@extends('admin.layouts.app')

@section('title', 'Counters')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">📊 Counters</h4>

    <a href="{{ route('admin.counters.create') }}" class="btn btn-primary">
        + Add Counter
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Value</th>
                    <th>Icon</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($counters as $counter)
                <tr>
                    <td>{{ $counter->id }}</td>

                    <td class="fw-semibold">{{ $counter->title }}</td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $counter->value }}
                        </span>
                    </td>

                    <td>
                        @if($counter->icon)
                            <img src="{{ asset($counter->icon) }}"
                                 width="40"
                                 class="rounded">
                        @endif
                    </td>

                    <td>{{ $counter->order }}</td>

                    <td>
                        @if($counter->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.counters.edit', $counter->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.counters.destroy', $counter->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this counter?')">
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