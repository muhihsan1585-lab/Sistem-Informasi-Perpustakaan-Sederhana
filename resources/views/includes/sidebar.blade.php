<aside class="sidebar" id="mainSidebar">
    <div class="sidebar-inner">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <svg width="24" height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8">

                    <path d="M4 4h4v16H4z" />
                    <path d="M10 4h4v16h-4z" />
                    <path d="M16 5l4-1 3 15-4 1z" />
                </svg>
            </div>

            <div>
                <h3>Library System</h3>
                <p>Management System</p>
            </div>
        </div>

        <div class="sidebar-divider"></div>

        <div class="sidebar-title">
            Menu Utama
        </div>

        <nav class="sidebar-menu">

            <a href="{{ auth()->user()->role === 'admin' ? url('/admin/dashboard') : url('/petugas/dashboard') }}"
                class="sidebar-link {{ request()->is('admin/dashboard') || request()->is('petugas/dashboard') ? 'active' : '' }}">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="8" height="8" rx="2" />
                        <rect x="13" y="3" width="8" height="5" rx="2" />
                        <rect x="13" y="10" width="8" height="11" rx="2" />
                        <rect x="3" y="13" width="8" height="8" rx="2" />
                    </svg>
                </span>
                <span>Dashboard</span>
            </a>

            <a href="{{ url('/categories') }}"
                class="sidebar-link {{ request()->is('categories*') ? 'active' : '' }}">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 7h16" />
                        <path d="M4 12h16" />
                        <path d="M4 17h10" />
                    </svg>
                </span>
                <span>Kategori</span>
            </a>

            <a href="{{ url('/books') }}"
                class="sidebar-link {{ request()->is('books*') ? 'active' : '' }}">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H19v18H7.5A2.5 2.5 0 0 0 5 22z" />
                        <path d="M5 4v18" />
                    </svg>
                </span>
                <span>Data Buku</span>
            </a>

            <a href="{{ url('/members') }}"
                class="sidebar-link {{ request()->is('members*') ? 'active' : '' }}">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <span>Data Anggota</span>
            </a>

            <a href="{{ url('/borrowings') }}"
                class="sidebar-link {{ request()->is('borrowings*') ? 'active' : '' }}">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                </span>
                <span>Peminjaman</span>
            </a>

            @if(auth()->user()->role === 'admin')
            <div class="sidebar-divider"></div>

            <div class="sidebar-title">
                Administrasi
            </div>
            <a href="{{ url('/users') }}"
                class="sidebar-link {{ request()->is('users*') ? 'active' : '' }}">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="8.5" cy="7" r="4" />
                        <path d="M20 8v6" />
                        <path d="M23 11h-6" />
                    </svg>
                </span>
                <span>Manajemen Pengguna</span>
            </a>
            @endif

        </nav>
    </div>
</aside>