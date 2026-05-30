@extends('layouts.app')

@section('title', 'Services')

@section('content')

{{-- HERO --}}
<section class="py-5 bg-light text-center">
    <div class="container">
        <h1 class="fw-bold">Comprehensive Financial Services</h1>
        <p class="text-muted">Solutions for every financial goal</p>
    </div>
</section>

{{-- SERVICES --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Services</h2>
        </div>

        <div class="row g-4">
            @foreach($services as $service)
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm border-0 p-3 text-center">

                        @if($service->icon)
                            <div class="mb-3">
                            <img src="{{ asset($service->icon) }}" width="40">

                            </div>
                        @endif
                        <h4 class="fw-semibold">{{ $service->title }}</h4>

                        <p class="text-muted">
                            {{ $service->description }}
                        </p>

                        <a href="#" class="btn btn-outline-primary btn-sm mt-auto">
                            Learn more
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">How It Works</h2>

        <div class="row text-center g-4">
            <div class="col-md-3">
                <div class="p-3 bg-white shadow-sm rounded">
                    <h5>01</h5>
                    <p>Book Consultation</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3 bg-white shadow-sm rounded">
                    <h5>02</h5>
                    <p>Financial Assessment</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3 bg-white shadow-sm rounded">
                    <h5>03</h5>
                    <p>Custom Strategy</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3 bg-white shadow-sm rounded">
                    <h5>04</h5>
                    <p>Ongoing Support</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Frequently Asked Questions</h2>

        <div class="accordion" id="faq">

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                        How do I get started?
                    </button>
                </h2>
                <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faq">
                    <div class="accordion-body">
                        Book a free consultation and our advisor will contact you.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                        What is minimum investment?
                    </button>
                </h2>
                <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faq">
                    <div class="accordion-body">
                        No minimum investment required.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-5 bg-primary text-white text-center">
    <div class="container">
        <h2 class="fw-bold">Ready to Start?</h2>
        <a href="{{ route('contact') }}" class="btn btn-light mt-3">
            Book Free Consultation
        </a>
    </div>
</section>

@endsection