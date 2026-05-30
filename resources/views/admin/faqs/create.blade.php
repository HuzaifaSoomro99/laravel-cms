@extends('admin.layouts.app')

@section('title', 'Create FAQ')

@section('content')

<div class="mb-4">
    <h4>➕ Create FAQ</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.faqs.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label">Question</label>
                    <input type="text" name="question" class="form-control" placeholder="Enter question">
                </div>

                <div class="col-12">
                    <label class="form-label">Answer</label>
                    <textarea name="answer" class="form-control" rows="4" placeholder="Enter answer"></textarea>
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
                        Save FAQ
                    </button>

                    <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

@endsection