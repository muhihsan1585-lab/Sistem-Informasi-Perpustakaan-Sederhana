<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    @include('includes.navbar')

    <div class="main-container">
        @include('includes.sidebar')

        <main class="content">
            @yield('content')
        </main>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('mainSidebar');

            if (!toggle || !sidebar) return;

            const container = sidebar.closest('.main-container');

            if (!container) return;

            function setSidebar(closed) {

                container.classList.toggle('sidebar-closed', closed);

                toggle.setAttribute(
                    'aria-expanded',
                    String(!closed)
                );

                localStorage.setItem(
                    'sidebarClosed',
                    String(closed)
                );
            }

            // Mengambil kondisi sidebar sebelumnya
            const isClosed =
                localStorage.getItem('sidebarClosed') === 'true';

            setSidebar(isClosed);

            // Membuka atau menutup sidebar
            toggle.addEventListener('click', function() {

                const closed =
                    container.classList.contains('sidebar-closed');

                setSidebar(!closed);
            });

        });
    </script>

</body>

</html>