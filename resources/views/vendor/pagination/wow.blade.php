@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination Navigation"
    class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-2xl p-2 shadow-sm">

    {{-- Prev --}}
    @if ($paginator->onFirstPage())
    <span class="px-3 py-2 rounded-xl text-slate-400 bg-slate-100 border border-slate-200 cursor-not-allowed">
        ‹
    </span>
    @else
    <a href="{{ $paginator->previousPageUrl() }}"
        class="px-3 py-2 rounded-xl text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 hover:border-slate-300 transition">
        ‹
    </a>
    @endif

    {{-- Numbers --}}
    <div class="hidden sm:flex items-center gap-2">
        @foreach ($elements as $element)
        @if (is_string($element))
        <span class="px-3 py-2 text-slate-400">{{ $element }}</span>
        @endif

        @if (is_array($element))
        @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
        <span class="px-4 py-2 rounded-xl font-bold text-white bg-[#3b82f6] shadow-sm">
            {{ $page }}
        </span>
        @else
        <a href="{{ $url }}"
            class="px-4 py-2 rounded-xl text-slate-700 bg-white border border-slate-200
                                      hover:bg-slate-100 hover:border-slate-300 transition">
            {{ $page }}
        </a>
        @endif
        @endforeach
        @endif
        @endforeach
    </div>

    {{-- Mobile current --}}
    <div class="sm:hidden px-4 py-2 rounded-xl font-bold text-slate-700 bg-slate-100 border border-slate-200">
        {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
    </div>

    {{-- Next --}}
    @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}"
        class="px-3 py-2 rounded-xl text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 hover:border-slate-300 transition">
        ›
    </a>
    @else
    <span class="px-3 py-2 rounded-xl text-slate-400 bg-slate-100 border border-slate-200 cursor-not-allowed">
        ›
    </span>
    @endif

</nav>
@endif
