@extends('admin.layouts.app')

@section('title', 'Edit Team Member')

@section('content')

<div class="mb-4">
    <h4>✏️ Edit Team Member</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.teams.update', $team->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ $team->name }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Position</label>
                    <input type="text" name="position" value="{{ $team->position }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">

                    @if($team->image)
                        <div class="mt-2">
                            <img src="{{ asset($team->image) }}" width="60">
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" value="{{ $team->order }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Facebook URL</label>
                    <input type="text" name="facebook" value="{{ $team->facebook }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">LinkedIn URL</label>
                    <input type="text" name="linkedin" value="{{ $team->linkedin }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Twitter URL</label>
                    <input type="text" name="twitter" value="{{ $team->twitter }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">

                        <option value="1" {{ $team->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ $team->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-primary">Update Member</button>
                    <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection