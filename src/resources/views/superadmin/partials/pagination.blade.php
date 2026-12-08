@if($paginator->hasPages())
    <nav style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;font-size:13px;gap:8px;">
        @if($paginator->onFirstPage())
            <span style="color:#94a3b8;">← Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="color:#1d4ed8;font-weight:600;">← Sebelumnya</a>
        @endif

        <span style="color:#64748b;">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }} ({{ $paginator->total() }} data)</span>

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="color:#1d4ed8;font-weight:600;">Berikutnya →</a>
        @else
            <span style="color:#94a3b8;">Berikutnya →</span>
        @endif
    </nav>
@endif
