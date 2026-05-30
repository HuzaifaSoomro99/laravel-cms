@extends('admin.layouts.app')

@section('title', 'Create Banner')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Create Banner</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Page Name</label>
                    <input type="text" name="page_name" class="form-control" placeholder="Enter page name">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter title">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sub Title</label>
                    <input type="text" name="subtitle" class="form-control" placeholder="Enter subtitle">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

            </div>

            <div class="mt-4">
                <button class="btn btn-success">
                    <i class="fa fa-save"></i> Save Banner
                </button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Back</a>
            </div>

        </form>
    </div>
</div>

@endsection