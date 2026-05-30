@extends('layouts.app')

@section('title', $post->title)

@section('content')

{{-- HERO --}}
<section class="py-5 bg-dark text-white text-center"
    style="background-image: url('{{ $post->image }}'); background-size: cover; background-position: center;">
    <div class="container py-5">
        <span class="badge bg-warning text-dark mb-3">Blog Post</span>

        <h1 class="fw-bold">{{ $post->title }}</h1>

        <p class="mt-3">
            <i class="fa fa-calendar"></i>
            {{ $post->created_at->format('F d, Y') }}
        </p>
    </div>
</section>

{{-- CONTENT --}}
<section class="py-5">
    <div class="container">
        <div class="row">

            {{-- MAIN CONTENT --}}
            <div class="col-lg-8">

                {{-- FEATURE IMAGE --}}
                 @if($post->image)
                     <img src="{{ $post->image }}" class="card-img-top" alt="{{ $post->title }}">
                @endif
                {{-- POST CONTENT --}}
                <div class="fs-6 lh-lg">
                    {!! $post->content !!}
                </div>

                {{-- TAGS --}}
                <div class="mt-4">
                    <strong>Tags:</strong>
                    <a href="#" class="btn btn-sm btn-outline-secondary">Investing</a>
                    <a href="#" class="btn btn-sm btn-outline-secondary">Wealth</a>
                    <a href="#" class="btn btn-sm btn-outline-secondary">Markets</a>
                </div>

                {{-- SHARE --}}
                <div class="mt-4">
                    <strong>Share:</strong>
                    <a href="#" class="btn btn-primary btn-sm"><i class="fa fa-facebook"></i></a>
                    <a href="#" class="btn btn-info btn-sm"><i class="fa fa-twitter"></i></a>
                    <a href="#" class="btn btn-dark btn-sm"><i class="fa fa-linkedin"></i></a>
                </div>

                {{-- COMMENTS (STATIC UI) --}}
                <hr class="my-5">

                <h4>Comments</h4>

                <div class="mb-3 p-3 border rounded">
                    <strong>Alex Morgan</strong>
                    <p class="mb-0">Great article! Very helpful insights.</p>
                </div>

                <div class="mb-3 p-3 border rounded ms-4">
                    <strong>Author Reply</strong>
                    <p class="mb-0">Thanks for your feedback!</p>
                </div>

                {{-- COMMENT FORM --}}
                <div class="mt-4">
                    <h5>Leave a Comment</h5>

                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Your Name">
                            </div>

                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="Your Email">
                            </div>

                            <div class="col-12">
                                <textarea class="form-control" rows="5" placeholder="Your Comment"></textarea>
                            </div>

                            <div class="col-12">
                                <button class="btn btn-primary">
                                    Post Comment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>

            {{-- SIDEBAR --}}
            <div class="col-lg-4">

                {{-- SEARCH --}}
                <div class="mb-4 p-3 border rounded">
                    <h5>Search</h5>
                    <input type="text" class="form-control" placeholder="Search articles...">
                </div>

                {{-- CATEGORIES --}}
                <div class="mb-4 p-3 border rounded">
                    <h5>Categories</h5>
                    <ul class="list-unstyled">
                        <li>Investment</li>
                        <li>Wealth Management</li>
                        <li>Retirement</li>
                        <li>Tax Advisory</li>
                    </ul>
                </div>

                {{-- RECENT POSTS --}}
                <div class="mb-4 p-3 border rounded">
                    <h5>Recent Posts</h5>
                    <p class="mb-1">5 Smart Investment Strategies</p>
                    <p class="mb-1">Understanding Credit Score</p>
                    <p class="mb-0">Building Wealth Tips</p>
                </div>

                {{-- TAGS --}}
                <div class="p-3 border rounded">
                    <h5>Tags</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-secondary">Investing</span>
                        <span class="badge bg-secondary">Markets</span>
                        <span class="badge bg-secondary">Wealth</span>
                        <span class="badge bg-secondary">ETFs</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

@endsection