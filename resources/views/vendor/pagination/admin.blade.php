@if ($paginator->hasPages())
<nav class="adm-pg" role="navigation" aria-label="Pagination Navigation">

    {{-- Info --}}
    <div class="adm-pg__info">
        <span class="adm-pg__muted">
            Showing
            <strong>{{ $paginator->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $paginator->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $paginator->total() }}</strong>
            results
        </span>
    </div>

    {{-- Links --}}
    <ul class="adm-pg__list">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
        <li class="adm-pg__item">
            <span class="adm-pg__btn is-disabled" aria-disabled="true">‹ Sebelumnya</span>
        </li>
        @else
        <li class="adm-pg__item">
            <a class="adm-pg__btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>
        </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
        {{-- "Three Dots" Separator --}}
        @if (is_string($element))
        <li class="adm-pg__item">
            <span class="adm-pg__btn is-disabled" aria-disabled="true">{{ $element }}</span>
        </li>
        @endif

        {{-- Array Of Links --}}
        @if (is_array($element))
        @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
        <li class="adm-pg__item">
            <span class="adm-pg__btn is-active" aria-current="page">{{ $page }}</span>
        </li>
        @else
        <li class="adm-pg__item">
            <a class="adm-pg__btn" href="{{ $url }}">{{ $page }}</a>
        </li>
        @endif
        @endforeach
        @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
        <li class="adm-pg__item">
            <a class="adm-pg__btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Selanjutnya ›</a>
        </li>
        @else
        <li class="adm-pg__item">
            <span class="adm-pg__btn is-disabled" aria-disabled="true">Selanjutnya ›</span>
        </li>
        @endif
    </ul>
</nav>

{{-- Styles (scoped-ish) --}}
<style>
    .adm-pg {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .adm-pg__info {
        flex: 1 1 auto;
    }

    .adm-pg__muted {
        color: #64748b;
        font-size: .9rem;
    }

    .adm-pg__list {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 0;
        margin: 0;
        flex: 0 0 auto;
    }

    .adm-pg__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 34px;
        padding: 0 10px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        background: #fff;
        color: #0f172a;
        text-decoration: none;
        font-weight: 700;
        font-size: .88rem;
        transition: background .15s ease, border-color .15s ease, transform .05s ease;
        user-select: none;
        white-space: nowrap;
    }

    .adm-pg__btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .adm-pg__btn:active {
        transform: translateY(1px);
    }

    .adm-pg__btn.is-active {
        background: #4f46e5;
        border-color: #4f46e5;
        color: #fff;
    }

    .adm-pg__btn.is-disabled {
        background: #f8fafc;
        color: #94a3b8;
        cursor: not-allowed;
    }

    @media (max-width: 640px) {
        .adm-pg {
            justify-content: center;
            text-align: center;
        }

        .adm-pg__info {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endif