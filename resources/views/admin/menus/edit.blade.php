@extends('admin.layouts.app')

@section('title', 'Edit Menu')

@section('content')

<div class="mb-4">
    <h4>✏️ Edit Menu</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Menu Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $menu->name }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">URL</label>
                    <input type="text" name="url" class="form-control" value="{{ $menu->url }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" value="{{ $menu->order }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">

                        <option value="1" {{ $menu->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ $menu->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-primary">
                        Update Menu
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