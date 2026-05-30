@extends('admin.layouts.app')

@section('title', 'Edit FAQ')

@section('content')

<div class="mb-4">
    <h4>✏️ Edit FAQ</h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label">Question</label>
                    <input type="text" name="question" class="form-control" value="{{ $faq->question }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Answer</label>
                    <textarea name="answer" class="form-control" rows="4">{{ $faq->answer }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" value="{{ $faq->order }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">

                        <option value="1" {{ $faq->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ $faq->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-primary">
                        Update FAQ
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