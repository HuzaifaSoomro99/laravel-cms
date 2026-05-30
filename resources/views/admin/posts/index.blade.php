@extends('admin.layouts.app')

@section('title', 'Posts')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">📌 Posts</h4>

    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
        + Add Post
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Image</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($posts as $post)
                <tr>

                    <td>{{ $post->id }}</td>

                    <td class="fw-semibold">{{ $post->title }}</td>

                    <td>{{ \Illuminate\Support\Str::limit($post->content, 50) }}</td>

                    <td>
                        @if($post->image)
                            <img src="{{ asset($post->image) }}" width="50">
                        @endif
                    </td>

                    <td>{{ $post->author }}</td>

                    <td>
                        @if($post->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.posts.edit', $post->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.posts.destroy', $post->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this post?')">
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