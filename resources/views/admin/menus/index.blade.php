@extends('admin.layouts.app')

@section('title', 'Menus')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">📌 Menus</h4>

    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
        + Add Menu
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>URL</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($menus as $menu)
                <tr>
                    <td>{{ $menu->id }}</td>

                    <td class="fw-semibold">{{ $menu->name }}</td>

                    <td>
                        <a href="{{ $menu->url }}" target="_blank">
                            {{ $menu->url }}
                        </a>
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $menu->order }}
                        </span>
                    </td>

                    <td>
                        @if($menu->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.menus.edit', $menu->id) }}" 
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.menus.destroy', $menu->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this menu?')">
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