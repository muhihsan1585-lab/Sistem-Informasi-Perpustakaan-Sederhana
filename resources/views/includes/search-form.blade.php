<div class="book-search-panel">

    <form action="{{ url()->current() }}"
        method="GET"
        class="book-search-form">

        <div class="book-search-input">

            <svg width="19" height="19"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8">

                <circle cx="11" cy="11" r="7" />
                <path d="m16 16 5 5" />

            </svg>

            <input
                type="search"
                name="search"
                aria-label="Pencarian data"
                value="{{ request('search') }}"
                placeholder="{{ $placeholder ?? 'Cari data...' }}">

        </div>

        @if ($showStatus ?? false)
        <select name="status">
            <option value="">Semua Status</option>

            <option value="borrowed"
                @selected(request('status')==='borrowed' )>
                Borrowed
            </option>

            <option value="returned"
                @selected(request('status')==='returned' )>
                Returned
            </option>
        </select>
        @endif

        <button type="submit" class="book-search-button">
            Cari
        </button>

        @if (filled(request('search')) || filled(request('status')))
        <a href="{{ url()->current() }}"
            class="book-reset-button">
            Reset
        </a>
        @endif

    </form>

</div>