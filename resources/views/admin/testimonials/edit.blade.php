@extends('admin.layouts.app')

@section('title', 'Edit Testimonial')

@section('content')

<div class="mb-4">
    <h4>✏️ Edit Testimonial</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ $testimonial->name }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Position</label>
                    <input type="text" name="position" value="{{ $testimonial->position }}" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="4">{{ $testimonial->message }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">

                    @if($testimonial->image)
                        <div class="mt-2">
                            <img src="{{ asset($testimonial->image) }}" width="60">
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Rating (1-5)</label>
                    <input type="number" name="rating" min="1" max="5" value="{{ $testimonial->rating }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">

                        <option value="1" {{ $testimonial->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ $testimonial->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-primary">Update Testimonial</button>
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection