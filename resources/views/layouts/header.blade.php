<header class="app-header d-flex align-items-center justify-between px-4 py-2 shadow-sm">
    <!-- Left: Logo + Toggle -->
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-link p-0 toggle-sidebar" id="sidebarToggle">
            <i class="bi bi-list fs-3"></i>
        </button>
        <a href="{{ url('/') }}" class="logo fw-bold fs-4 text-white text-decoration-none">
            <span class="logo-icon">⚡</span>ATS
        </a>
    </div>
    <div class="empty-space" style="margin-right:60px;"></div>

    <!-- Center: Search -->
    <div class="search-wrapper flex-grow-1 px-4">
        <input type="text" class="form-control search-bar" placeholder="Search candidates...">
    </div>

    <!-- Right: Icons + Profile -->
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-icon position-relative">
            <i class="fa fa-bell"></i>
            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill">3</span>
        </button>
        <button class="btn btn-icon">
            <i class="bi bi-gear fs-5"></i>
        </button>

        <!-- Profile Dropdown -->
        <div class="dropdown">
            <a class="d-flex align-items-center dropdown-toggle text-white text-decoration-none" href="#" role="button"
                data-bs-toggle="dropdown">
                <img src="{{ asset('images/user.png') }}" class="rounded-circle me-2" width="36" height="36"
                    alt="Profile">
                <span>{{ auth()->user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li><a class="dropdown-item" href="#">Profile</a></li>
                <li><a class="dropdown-item" href="#">Settings</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form method="POST" action="{{ route('user.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

<script>
    document.addEventListener("scroll", function () {
        const header = document.querySelector(".app-header");
        if (window.scrollY > 10) {
            header.classList.add("scrolled");
        } else {
            header.classList.remove("scrolled");
        }
    });
</script>