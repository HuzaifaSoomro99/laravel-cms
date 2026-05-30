@extends('admin.layouts.app')

@section('title', 'Team Members')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">👥 Team Members</h4>

    <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">
        + Add Member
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
                    <th>Image</th>
                    <th>Facebook</th>
                    <th>LinkedIn</th>
                    <th>Twitter</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($teams as $team)
                <tr>

                    <td>{{ $team->id }}</td>

                    <td class="fw-semibold">{{ $team->name }}</td>

                    <td>{{ $team->position }}</td>

                    <td>
                        @if($team->image)
                            <img src="{{ asset($team->image) }}" width="40">
                        @endif
                    </td>

                    <td>{{ $team->facebook }}</td>

                    <td>{{ $team->linkedin }}</td>

                    <td>{{ $team->twitter }}</td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $team->order }}
                        </span>
                    </td>

                    <td>
                        @if($team->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.teams.edit', $team->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.teams.destroy', $team->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this member?')">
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