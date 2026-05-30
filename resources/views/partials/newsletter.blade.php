<section class="py-5 bg-light">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-sm border-0 p-4 text-center">

                    <h3 class="mb-2">Stay Updated</h3>
                    <p class="text-muted">Subscribe to our newsletter</p>

                    <form action="{{ route('newsletter.store') }}" method="POST" class="d-flex gap-2 justify-content-center">
                        @csrf

                        <input type="email" name="email"
                               class="form-control w-50"
                               placeholder="Enter your email"
                               required>

                        <button class="btn btn-primary">
                            Subscribe
                        </button>

                    </form>

                </div>

            </div>
        </div>

    </div>
</section>