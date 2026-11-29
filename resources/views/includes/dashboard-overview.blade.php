
@php
    $cards = [
        [
            'label' => 'Jumlah Judul Buku',
            'value' => $libraryOverview['titles'],
            'description' => 'Total judul dalam koleksi',
            'color' => 'purple',
            'icon' => 'M4 19V5a2 2 0 0 1 2-2h14v18H6a2 2 0 0 1 0-4h14'
        ],
        [
            'label' => 'Stok Buku Tersedia',
            'value' => $libraryOverview['stock'],
            'description' => 'Eksemplar siap dipinjam',
            'color' => 'green',
            'icon' => 'M4 4h4v16H4z M10 4h4v16h-4z M16 5l4-1 3 15-4 1z'
        ],
        [
            'label' => 'Jumlah Anggota',
            'value' => $libraryOverview['members'],
            'description' => 'Anggota terdaftar',
            'color' => 'blue',
            'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M22 21v-2a4 4 0 0 0-3-4 M16 3a4 4 0 0 1 0 8'
        ],
        [
            'label' => 'Sedang Dipinjam',
            'value' => $libraryOverview['borrowed'],
            'description' => 'Eksemplar belum dikembalikan',
            'color' => 'orange',
            'icon' => 'M4 7h16 M15 2l5 5-5 5 M20 17H4 M9 12l-5 5 5 5'
        ]
    ];
@endphp

<div class="overview-dashboard">

    <div class="overview-heading">

        <div>
            <h1>
                Dashboard {{ ucfirst(auth()->user()->role) }}
            </h1>

            <p>
                Ringkasan aktivitas dan koleksi perpustakaan.
            </p>
        </div>

        <div class="overview-date">
            {{ now()->locale('id')->translatedFormat('d F Y') }}
        </div>

    </div>

    {{-- Statistik Perpustakaan --}}

    <div class="overview-stats">

        @foreach ($cards as $card)

            <div class="overview-card">

                <div class="overview-card-top">

                    <span>{{ $card['label'] }}</span>

                    <div class="overview-icon {{ $card['color'] }}">

                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="{{ $card['icon'] }}"/>

                        </svg>

                    </div>

                </div>

                <h2>
                    {{ number_format($card['value'], 0, ',', '.') }}
                </h2>

                <p>{{ $card['description'] }}</p>

            </div>

        @endforeach

    </div>

    {{-- Grafik Ketersediaan Koleksi --}}

    <section class="overview-panel">

        <div class="overview-panel-heading">
            <h3>Ketersediaan Koleksi</h3>
            <p>Distribusi stok buku perpustakaan saat ini.</p>
        </div>

        <div class="overview-chart-content">

            <div class="overview-chart">

                <svg viewBox="0 0 140 140">

                    <circle cx="70" cy="70" r="54"
                        fill="none"
                        stroke="#e8dcf5"
                        stroke-width="14"/>

                    <circle cx="70" cy="70" r="54"
                        fill="none"
                        stroke="#572797"
                        stroke-width="14"
                        pathLength="100"
                        stroke-dasharray="{{ $libraryOverview['percentage'] }} 100"
                        transform="rotate(-90 70 70)"/>

                </svg>

                <div class="overview-chart-center">
                    <strong>
                        {{ $libraryOverview['percentage'] }}%
                    </strong>
                    <span>Tersedia</span>
                </div>

            </div>

            <div class="overview-chart-info">

                <div class="overview-legend">

                    <span class="overview-dot available"></span>

                    <span>Buku tersedia</span>

                    <strong>
                        {{ $libraryOverview['stock'] }}
                    </strong>

                </div>

                <div class="overview-legend">

                    <span class="overview-dot borrowed"></span>

                    <span>Buku sedang dipinjam</span>

                    <strong>
                        {{ $libraryOverview['borrowed'] }}
                    </strong>

                </div>

                <div class="overview-total">

                    <span>Total eksemplar buku</span>

                    <strong>
                        {{ $libraryOverview['total'] }}
                    </strong>

                </div>

                <p class="overview-note">
                    Statistik diperbarui berdasarkan data
                    peminjaman dan pengembalian buku.
                </p>

            </div>

        </div>

    </section>

</div>
