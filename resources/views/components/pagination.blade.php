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

        .app-page-btn svg {
            width: 16px;
            height: 16px;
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

    <div class="app-pagination-wrapper">
        <div class="app-pagination-info">
            Menampilkan {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }}
            dari {{ $paginator->total() }} hasil
        </div>

        <div class="app-pagination-buttons">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="app-page-btn disabled">
                    <i data-lucide="chevron-left"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="app-page-btn">
                    <i data-lucide="chevron-left"></i>
                </a>
            @endif

            {{-- Page Numbers --}}
@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $start = max(1, $current - 1);
    $end = min($last, $current + 1);
@endphp

@if ($start > 1)
    <a href="{{ $paginator->url(1) }}" class="app-page-btn">1</a>

    @if ($start > 2)
        <span class="app-page-btn disabled">ÔÇª</span>
    @endif
@endif

@for ($page = $start; $page <= $end; $page++)
    <a href="{{ $paginator->url($page) }}"
       class="app-page-btn {{ $current == $page ? 'active' : '' }}"
       @if ($current == $page) aria-current="page" @endif>
        {{ $page }}
    </a>
@endfor

@if ($end < $last)
    @if ($end < $last - 1)
        <span class="app-page-btn disabled">ÔÇª</span>
    @endif

    <a href="{{ $paginator->url($last) }}" class="app-page-btn">
        {{ $last }}
    </a>
@endif

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="app-page-btn">
                    <i data-lucide="chevron-right"></i>
                </a>
            @else
                <span class="app-page-btn disabled">
                    <i data-lucide="chevron-right"></i>
                </span>
            @endif
        </div>
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
@endif
