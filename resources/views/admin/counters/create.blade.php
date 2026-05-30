@extends('admin.layouts.app')

@section('title', 'Create Counter')

@section('content')

<div class="mb-4">
    <h4>➕ Create Counter</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.counters.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter title">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Value</label>
                    <input type="text" name="value" class="form-control" placeholder="e.g 500+">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Icon</label>
                    <input type="file" name="icon" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" placeholder="1">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Select Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-success">
                        Save Counter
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