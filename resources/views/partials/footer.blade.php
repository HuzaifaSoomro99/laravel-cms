<footer class="bg-dark text-light pt-5">

    <div class="container">

        <div class="row">

            <!-- 🔹 Brand / About -->
            <div class="col-lg-4 col-md-6 mb-4">

                <h4 class="fw-bold mb-3">
                    {{ $settings->site_name }}
                </h4>

                <p class="text-muted">
                    {{ $settings->footer_text }}
                </p>

                <!-- Social Links -->
                <div class="d-flex gap-3 mt-3">

                    @if($settings->facebook)
                        <a href="{{ $settings->facebook }}" target="_blank" class="text-light fs-5">
                            <i class="fab fa-facebook"></i>
                        </a>
                    @endif

                    @if($settings->twitter)
                        <a href="{{ $settings->twitter }}" target="_blank" class="text-light fs-5">
                            <i class="fab fa-twitter"></i>
                        </a>
                    @endif

                    @if($settings->linkedin)
                        <a href="{{ $settings->linkedin }}" target="_blank" class="text-light fs-5">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    @endif

                    @if($settings->instagram)
                        <a href="{{ $settings->instagram }}" target="_blank" class="text-light fs-5">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif

                </div>

            </div>

            <!-- 🔹 Contact Info -->
            <div class="col-lg-4 col-md-6 mb-4">

                <h5 class="fw-bold mb-3">Contact Info</h5>

                @if($settings->address)
                    <p class="mb-2">
                        <i class="fa fa-map-marker-alt me-2"></i>
                        {{ $settings->address }}
                    </p>
                @endif

                @if($settings->email)
                    <p class="mb-2">
                        <i class="fa fa-envelope me-2"></i>
                        {{ $settings->email }}
                    </p>
                @endif

                @if($settings->phone)
                    <p class="mb-2">
                        <i class="fa fa-phone me-2"></i>
                        {{ $settings->phone }}
                    </p>
                @endif

            </div>

            <!-- 🔹 Working Hours -->
            <div class="col-lg-4 col-md-12 mb-4">

                <h5 class="fw-bold mb-3">Working Hours</h5>

                <p class="mb-2">
                    <i class="fa fa-calendar me-2"></i>
                    {{ $settings->starting_day }} - {{ $settings->ending_day }}
                </p>

                <p class="mb-2">
                    <i class="fa fa-clock me-2"></i>
                    {{ $settings->on_timing }} - {{ $settings->off_timing }}
                </p>

            </div>

        </div>

        <hr class="border-secondary">

        <!-- 🔹 Bottom Bar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pb-3">

            <p class="mb-2 mb-md-0 text-muted">
                © {{ date('Y') }} {{ $settings->site_name }}. All Rights Reserved.
            </p>

            <div class="d-flex gap-3">
                <a href="#" class="text-muted text-decoration-none">Privacy Policy</a>
                <a href="#" class="text-muted text-decoration-none">Terms</a>
                <a href="#" class="text-muted text-decoration-none">Support</a>
            </div>

        </div>

    </div>

</footer>