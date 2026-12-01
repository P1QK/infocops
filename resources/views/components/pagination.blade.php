@if ($paginator->hasPages())
    <div class="pagination-bar no-print">
        <div class="tabular">
            แสดง {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} จากทั้งหมด {{ $paginator->total() }} รายการ
        </div>
        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-btn disabled">ก่อนหน้า</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-btn">ก่อนหน้า</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="page-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-btn">ถัดไป</a>
            @else
                <span class="page-btn disabled">ถัดไป</span>
            @endif
        </div>
    </div>
@endif
