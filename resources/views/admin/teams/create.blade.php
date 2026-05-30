@extends('admin.layouts.app')

@section('title', 'Create Team Member')

@section('content')

<div class="mb-4">
    <h4>➕ Create Team Member</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.teams.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter name">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Position</label>
                    <input type="text" name="position" class="form-control" placeholder="Enter position">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" placeholder="Enter order">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Facebook URL</label>
                    <input type="text" name="facebook" class="form-control" placeholder="Facebook link">
                </div>

                <div class="col-md-6">
                    <label class="form-label">LinkedIn URL</label>
                    <input type="text" name="linkedin" class="form-control" placeholder="LinkedIn link">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Twitter URL</label>
                    <input type="text" name="twitter" class="form-control" placeholder="Twitter link">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-success">Save Member</button>
                    <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection