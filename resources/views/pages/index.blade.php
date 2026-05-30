@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- ================= HERO ================= --}}
@if($banner)
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left Content -->
            <div class="col-lg-6">

                <span class="badge bg-dark mb-3">
                    Trusted Financial Solutions
                </span>

                <h1 class="display-5 fw-bold">
                    {{ $banner->title }}
                </h1>

                @if($banner->subtitle)
                    <p class="lead text-muted">
                        {{ $banner->subtitle }}
                    </p>
                @endif

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('service') }}" class="btn btn-primary">
                        Explore Services
                    </a>

                    <a href="{{ route('about') }}" class="btn btn-outline-dark">
                        Learn More
                    </a>
                </div>

            </div>

            <!-- Right Image -->
            <div class="col-lg-6 text-center mt-4 mt-lg-0">

                @if($banner->image)
                    <img src="{{ $banner->image }}"
                         class="img-fluid rounded shadow"
                         alt="{{ $banner->title }}">
                @endif

            </div>

        </div>
    </div>
</section>
@endif


{{-- ================= SERVICES ================= --}}
<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Services</h2>
        </div>

        <div class="row g-4">

            @foreach($services as $service)
                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 shadow-sm border-0 text-center p-3">

                        <div class="mb-3 fs-2 text-primary">
                            <img src="{{ asset($service->icon) }}" width="40">

                        </div>

                        <h5>{{ $service->title }}</h5>
                        <p class="text-muted">
                            {{ $service->description }}
                        </p>

                    </div>

                </div>
            @endforeach

        </div>

    </div>
</section>


{{-- ================= WHY US ================= --}}
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center">
            <h2 class="fw-bold">Why Choose Us</h2>
            <p class="text-muted">
                We combine financial expertise with technology.
            </p>
        </div>

    </div>
</section>


{{-- ================= COUNTERS ================= --}}
<section class="py-5">
    <div class="container">

        <div class="text-center mb-4">
            <h2 class="fw-bold">Our Statistics</h2>
        </div>

        <div class="row text-center g-4">

            @foreach($counters->where('status', 1)->sortBy('order') as $counter)
                <div class="col-md-3">

                    <div class="p-3">

                        <div class="fs-2 text-primary">
                            <img src="{{ asset($counter->icon) }}"
                                 width="40"
                                 class="rounded">
                        </div>

                        <h3 class="fw-bold">
                            {{ $counter->value }}
                        </h3>

                        <p class="text-muted">
                            {{ $counter->title }}
                        </p>

                    </div>

                </div>
            @endforeach

        </div>

    </div>
</section>


{{-- ================= TESTIMONIALS ================= --}}
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Testimonials</h2>
        </div>

        <div class="row g-4">

            @foreach($testimonials as $testimonial)
                @if($testimonial->status)

                    <div class="col-md-4">

                        <div class="card border-0 shadow-sm h-100 p-3 text-center">

                            <img src="{{ $testimonial->image }}"
                                 class="rounded-circle mx-auto mb-3"
                                 width="80"
                                 height="80"
                                 alt="{{ $testimonial->name }}">

                            <h5>{{ $testimonial->name }}</h5>
                            <small class="text-muted">{{ $testimonial->position }}</small>

                            <p class="mt-3 text-muted">
                                {{ $testimonial->message }}
                            </p>

                            <span class="badge bg-warning text-dark">
                                Rating: {{ $testimonial->rating }}/5
                            </span>

                        </div>

                    </div>

                @endif
            @endforeach

        </div>

    </div>
</section>


{{-- ================= BLOG ================= --}}
<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Latest Insights</h2>
        </div>

        <div class="row g-4">

            @foreach($posts as $post)
                <div class="col-md-4">

                    <div class="card h-100 shadow-sm border-0">

                        @if($post->image)
                            <img src="{{ $post->image }}" class="card-img-top" alt="{{ $post->title }}">
                        @endif

                        <div class="card-body">

                            <h5>{{ $post->title }}</h5>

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

    </div>
</section>

@endsection