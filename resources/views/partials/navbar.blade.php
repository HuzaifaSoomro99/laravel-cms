<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold text-white" href="/">
            {{ $settings->site_name }}
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">

                @foreach($menus as $menu)
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ $menu->url }}">
                            {{ $menu->name }}
                        </a>
                    </li>
                @endforeach

            </ul>
        </div>

    </div>
</nav>