@if ($paginator->hasPages())
    <nav aria-label="Pagination" style="display:flex;justify-content:center;gap:12px;align-items:center;margin-top:24px;">
        @if ($paginator->onFirstPage())
            <span class="btn btn-outline btn-sm" style="opacity:0.4;pointer-events:none;">← Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline btn-sm">← Previous</a>
        @endif

        <span style="font-size:12px;letter-spacing:0.12em;text-transform:uppercase;color:var(--ink-muted);">
            Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        </span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline btn-sm">Next →</a>
        @else
            <span class="btn btn-outline btn-sm" style="opacity:0.4;pointer-events:none;">Next →</span>
        @endif
    </nav>
@endif
