@extends('admin.layouts.app')

@section('title', 'Edit Counter')

@section('content')

<div class="mb-4">
    <h4>✏️ Edit Counter</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.counters.update', $counter->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $counter->title }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Value</label>
                    <input type="text" name="value" class="form-control" value="{{ $counter->value }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Current Icon</label><br>
                    @if($counter->icon)
                        <img src="{{ asset($counter->icon) }}" width="50" class="rounded mb-2">
                    @endif
                    <input type="file" name="icon" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" value="{{ $counter->order }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Select Status</option>

                        <option value="1" {{ $counter->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ $counter->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-primary">
                        Update Counter
                    </button>

                    <a href="{{ route('admin.counters.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

@endsection