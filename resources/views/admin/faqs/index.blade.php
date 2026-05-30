@extends('admin.layouts.app')

@section('title', 'FAQs')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">❓ FAQs</h4>

    <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">
        + Add FAQ
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($faqs as $faq)
                <tr>
                    <td>{{ $faq->id }}</td>

                    <td class="fw-semibold">
                        {{ $faq->question }}
                    </td>

                    <td>
                        {{ \Illuminate\Support\Str::limit($faq->answer, 60) }}
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $faq->order }}
                        </span>
                    </td>

                    <td>
                        @if($faq->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.faqs.edit', $faq->id) }}" 
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.faqs.destroy', $faq->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this FAQ?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection