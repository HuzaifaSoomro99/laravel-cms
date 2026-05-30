@extends('admin.layouts.app')

@section('title', 'Create Menu')

@section('content')

<div class="mb-4">
    <h4>➕ Create Menu</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.menus.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Menu Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter menu name">
                </div>

                <div class="col-md-6">
                    <label class="form-label">URL</label>
                    <input type="text" name="url" class="form-control" placeholder="/about or full link">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" placeholder="1">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-success">
                        Save Menu
                    </button>

                    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

@endsection