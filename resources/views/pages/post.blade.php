@extends('layouts.app')

@section('title', 'Financial Insights')

@section('content')

{{-- HERO --}}
<section class="py-5 bg-light text-center">
    <div class="container">
        <h1 class="fw-bold">Financial Insights & Analysis</h1>
        <p class="text-muted">Expert investment tips, market analysis and wealth guides</p>
    </div>
</section>

{{-- BLOG + SIDEBAR --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4">

            {{-- POSTS --}}
            <div class="col-lg-8">
                <div class="row g-4">

                    @foreach($posts as $post)
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">

                            @if($post->image)
                                <img src="{{ $post->image }}" class="card-img-top" alt="{{ $post->title }}">
                            @endif

                            <div class="card-body">
                                <h5 class="card-title">{{ $post->title }}</h5>

                                <p class="text-muted">
                                    {{ $post->excerpt }}
                                </p>

                                <a href="{{ route('post.show', $post->id) }}" class="btn btn-primary btn-sm">
                                    Read More
                                </a>
                            </div>

                        </div>
                    </div>
                    @endforeach

                </div>

                {{-- PAGINATION --}}
                <div class="mt-4">
                    {{-- {{ $posts->links() }} --}}
                </div>
            </div>

            {{-- SIDEBAR --}}
            <div class="col-lg-4">

                {{-- SEARCH --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Search</h5>
                        <input type="text" class="form-control" placeholder="Search articles...">
                    </div>
                </div>

                {{-- CATEGORIES --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Categories</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                Investment <span>12</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                Wealth Management <span>8</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                Retirement <span>6</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                Tax Advisory <span>9</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- RECENT POSTS --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Recent Posts</h5>

                        @foreach($posts->take(3) as $post)
                        <div class="d-flex mb-3">
                            @if($post->image)
                                <img src="{{ $post->image }}" width="60" height="60" class="rounded me-2">
                            @endif
                            <div>
                                <small class="d-block">{{ $post->title }}</small>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>

                {{-- TAGS --}}
                <div class="card">
                    <div class="card-body">
                        <h5>Tags</h5>

                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-secondary">Investing</span>
                            <span class="badge bg-secondary">Wealth</span>
                            <span class="badge bg-secondary">Retirement</span>
                            <span class="badge bg-secondary">Taxes</span>
                            <span class="badge bg-secondary">Markets</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

@endsection