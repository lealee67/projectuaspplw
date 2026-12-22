@if ($paginator->hasPages())
    <style>
        .app-pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .app-pagination-info {
            font-size: 12px;
            color: var(--muted);
        }

        .app-pagination-buttons {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .app-page-btn {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--white);
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
        }

        .app-page-btn:hover:not(.disabled):not(.active) {
            border-color: var(--gold);
            background: #FFFBF0;
        }

        .app-page-btn.active {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
        }

        .app-page-btn.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>

    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();

        if ($last <= 5) {
            $pages = range(1, $last);
        } elseif ($current <= 2) {
            $pages = [1, 2, 3, '...', $last];
        } elseif ($current >= $last - 1) {
            $pages = [1, '...', $last - 2, $last - 1, $last];
        } else {
            $pages = [1, '...', $current - 1, $current, $current + 1, '...', $last];
        }
    @endphp

    <div class="app-pagination-wrapper">
        <div class="app-pagination-info">
            Menampilkan {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }}
            dari {{ $paginator->total() }} hasil
        </div>

        <div class="app-pagination-buttons">
            @if ($paginator->onFirstPage())
                <span class="app-page-btn disabled">‹</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="app-page-btn">‹</a>
            @endif

            @foreach ($pages as $page)
                @if ($page === '...')
                    <span class="app-page-btn disabled">&hellip;</span>
                @else
                    <a href="{{ $paginator->url($page) }}"
                       class="app-page-btn {{ $current == $page ? 'active' : '' }}"
                       @if ($current == $page) aria-current="page" @endif>
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="app-page-btn">›</a>
            @else
                <span class="app-page-btn disabled">›</span>
            @endif
        </div>
    </div>
@endif
