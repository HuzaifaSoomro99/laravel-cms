@extends('layouts.app')

@section('title', 'About Us')

@section('content')

{{-- ================= HERO ================= --}}
@if($page && $page->banner_image)
<section class="position-relative text-white">

    <div class="bg-dark" style="height:300px; background:url('{{ $page->banner_image }}') center/cover no-repeat;">
        <div class="d-flex align-items-center justify-content-center h-100 bg-dark bg-opacity-50">

            <div class="text-center">

                <h1 class="fw-bold">
                    {{ $page->banner_title ?? 'About Us' }}
                </h1>

                <nav>
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item">
                            <a href="/" class="text-white">Home</a>
                        </li>
                        <li class="breadcrumb-item active text-white">
                            About
                        </li>
                    </ol>
                </nav>

            </div>

        </div>
    </div>

</section>
@endif


{{-- ================= ABOUT CONTENT ================= --}}
@if($page)
<section class="py-5">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-12 text-center">

                <h2 class="fw-bold mb-4">
                    {{ $page->title }}
                </h2>

                <div class="text-muted">
                    {!! $page->content !!}
                </div>

            </div>

        </div>

    </div>
</section>
@endif


{{-- ================= MISSION VISION VALUES ================= --}}
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Mission, Vision & Values</h2>
        </div>

        <div class="row g-4">

            @foreach($mission_visions as $mv)
                <div class="col-md-4">

                    <div class="card h-100 border-0 shadow-sm text-center p-4">

                        <h5 class="fw-bold">
                            {{ $mv->type }}
                        </h5>

                        <p class="text-muted mt-2">
                            {{ $mv->description }}
                        </p>

                    </div>

                </div>
            @endforeach

        </div>

    </div>
</section>


{{-- ================= TEAM ================= --}}
<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Team</h2>
        </div>

        <div class="row g-4">

            @foreach($teams as $team)
                <div class="col-sm-6 col-lg-3">

                    <div class="card border-0 shadow-sm text-center h-100">

                        @if($team->image)
                            <img src="{{ $team->image }}"
                                 class="card-img-top"
                                 style="height:250px; object-fit:cover;"
                                 alt="{{ $team->name }}">
                        @endif

                        <div class="card-body">

                            <h5 class="fw-bold mb-1">
                                {{ $team->name }}
                            </h5>

                            <p class="text-muted">
                                {{ $team->position }}
                            </p>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

    </div>
</section>


{{-- ================= COUNTERS ================= --}}
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Statistics</h2>
        </div>

        <div class="row text-center g-4">

            @foreach($counters as $counter)
                <div class="col-md-3">

                    <div class="p-3">

                        <div class="fs-2 text-primary">
                            <i class="{{ $counter->icon }}"></i>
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

@endsection