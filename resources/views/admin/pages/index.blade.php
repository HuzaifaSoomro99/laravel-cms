@extends('admin.layouts.app')

@section('title', 'Pages')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">📌 Pages</h4>

    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
        + Add Page
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Banner Title</th>
                    <th>Banner Image</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($pages as $page)
                <tr>

                    <td>{{ $page->id }}</td>

                    <td class="fw-semibold">{{ $page->title }}</td>

                    <td>{{ $page->banner_title }}</td>

                    <td>
                        @if($page->banner_image)
                            <img src="{{ asset($page->banner_image) }}" width="60">
                        @endif
                    </td>

                    <td>
                        @if($page->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.pages.edit', $page->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.pages.destroy', $page->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this page?')">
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