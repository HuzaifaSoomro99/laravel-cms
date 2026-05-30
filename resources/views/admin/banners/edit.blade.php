@extends('admin.layouts.app')

@section('title', 'Edit Banner')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Edit Banner</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Page Name</label>
                    <input type="text" name="page_name" value="{{ $banner->page_name }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ $banner->title }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sub Title</label>
                    <input type="text" name="subtitle" value="{{ $banner->subtitle }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Current Image</label><br>
                    @if($banner->image)
                        <img src="{{ asset('storage/'.$banner->image) }}" width="80" class="rounded">
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Change Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ $banner->status ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$banner->status ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

            </div>

            <div class="mt-4">
                <button class="btn btn-primary">
                    <i class="fa fa-edit"></i> Update Banner
                </button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Back</a>
            </div>

        </form>
    </div>
</div>

@endsection