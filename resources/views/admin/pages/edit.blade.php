@extends('admin.layouts.app')

@section('title', 'Edit Page')

@section('content')

<div class="mb-4">
    <h4>✏️ Edit Page</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ $page->title }}" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="4">{{ $page->content }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Banner Title</label>
                    <input type="text" name="banner_title" value="{{ $page->banner_title }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Banner Image</label>
                    <input type="file" name="banner_image" class="form-control">

                    @if($page->banner_image)
                        <div class="mt-2">
                            <img src="{{ asset($page->banner_image) }}" width="80">
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">

                        <option value="1" {{ $page->status == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $page->status == 0 ? 'selected' : '' }}>Inactive</option>

                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-primary">Update Page</button>
                    <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection 