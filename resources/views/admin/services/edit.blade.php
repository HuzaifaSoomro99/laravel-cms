@extends('admin.layouts.app')

@section('title', 'Edit Service')

@section('content')

<div class="mb-4">
    <h4>✏️ Edit Service</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ $service->title }}" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ $service->description }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Icon</label>
                    <input type="file" name="icon" class="form-control">

                    @if($service->icon)
                        <div class="mt-2">
                            <img src="{{ asset($service->icon) }}" width="50">
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">

                    @if($service->image)
                        <div class="mt-2">
                            <img src="{{ asset($service->image) }}" width="50">
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" value="{{ $service->order }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">

                        <option value="">-- Select Status --</option>

                        <option value="1" {{ $service->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ $service->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-primary">Update Service</button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection