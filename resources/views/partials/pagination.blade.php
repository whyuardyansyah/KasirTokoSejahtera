@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        <span>
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}
            dari {{ $paginator->total() }} data
        </span>
        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-link disabled">‹ Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-link">‹ Sebelumnya</a>
            @endif

            <span class="page-current">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-link">Berikutnya ›</a>
            @else
                <span class="page-link disabled">Berikutnya ›</span>
            @endif
        </div>
    </nav>
@endif
