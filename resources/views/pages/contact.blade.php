@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

{{-- HERO --}}
<section class="py-5 bg-light text-center">
    <div class="container">
        <h1>{{ $page->banner_title ?? 'Contact Us' }}</h1>

        @if($page && $page->banner_image)
            <img src="{{ $page->banner_image }}" class="img-fluid rounded mt-3">
        @endif
    </div>
</section>

{{-- CONTACT INFO --}}
<section class="py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="border p-3 rounded">
                    <h5>Address</h5>
                    <p>{{ $settings->address ?? '' }}</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="border p-3 rounded">
                    <h5>Phone</h5>
                    <p>{{ $settings->phone ?? '' }}</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="border p-3 rounded">
                    <h5>Email</h5>
                    <p>{{ $settings->email ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FORM --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Send Message</h2>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="{{ route('admin.contacts.store') }}" method="POST" class="card p-4 shadow-sm">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                        </div>

                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="phone" class="form-control" placeholder="Phone">
                        </div>

                        <div class="col-md-6">
                            <select name="subject" class="form-select">
                                <option>Select Service</option>
                                <option>Investment Planning</option>
                                <option>Wealth Management</option>
                                <option>Retirement Planning</option>
                                <option>Tax Advisory</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <textarea name="message" class="form-control" rows="5" placeholder="Message"></textarea>
                        </div>

                        <div class="col-12 text-center">
                            <button class="btn btn-primary px-5">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection