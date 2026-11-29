<nav class="navbar">

    <div class="navbar-left">

        <button type="button"
            id="sidebarToggle"
            class="sidebar-toggle"
            aria-label="Buka atau tutup menu"
            aria-controls="mainSidebar"
            aria-expanded="true">

            <svg width="23" height="23"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round">

                <path d="M4 6h16" />
                <path d="M4 12h16" />
                <path d="M4 18h16" />

            </svg>

        </button>

        <div class="brand">
            Sistem Informasi Perpustakaan
        </div>

    </div>

    <div class="nav-user">

        <span>{{ Auth::user()->name }}</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn-logout">
                Logout
            </button>

        </form>

    </div>

</nav>