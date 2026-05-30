@extends('admin.layouts.app')

@section('title', 'Edit Mission / Vision')

@section('content')

<div class="mb-4">
    <h4>✏️ Edit Mission / Vision</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.mission-visions.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Type</label>
                    <input type="text" name="type" value="{{ $item->type }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ $item->title }}" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="5" class="form-control">{{ $item->description }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">-- Select Status --</option>

                        <option value="1" {{ $item->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ $item->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-primary">
                        Update Mission
                    </button>

                    <a href="{{ route('admin.mission-visions.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

@endsection