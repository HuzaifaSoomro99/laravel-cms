@extends('admin.layouts.app')

@section('title', 'Edit Post')

@section('content')

<div class="mb-4">
    <h4>✏️ Edit Post</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ $post->title }}" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="4">{{ $post->content }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" value="{{ $post->author }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">

                    @if($post->image)
                        <div class="mt-2">
                            <img src="{{ asset($post->image) }}" width="80">
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">

                        <option value="1" {{ $post->status == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $post->status == 0 ? 'selected' : '' }}>Inactive</option>

                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-primary">Update Post</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection