<nav class="d-flex justify-content-center my-5" aria-label="navigation">
    <ul class="pagination pagination-warning-soft rounded mb-0">
        <!-- لینک صفحه قبلی -->
        @if ($item->onFirstPage())
            <li class="page-item mb-0 disabled">
                <a class="page-link" href="#" tabindex="-1"><i class="fas fa-angle-double-right"></i></a>
            </li>
        @else
            <li class="page-item mb-0">
                <a class="page-link" href="{{ $item->previousPageUrl() }}" tabindex="-1"><i class="fas fa-angle-double-right"></i></a>
            </li>
        @endif

        @php
            $totalPages = $item->lastPage();
            $currentPage = $item->currentPage();
            $visiblePages = 2; // تعداد صفحات قبل و بعد از صفحه فعلی که نمایش داده می‌شوند
        @endphp

        <!-- لینک صفحه اول -->
        @if ($currentPage > 1 + $visiblePages)
            <li class="page-item mb-0">
                <a class="page-link" href="{{ $item->url(1) }}">1</a>
            </li>
            @if ($currentPage > 2 + $visiblePages)
                <li class="page-item mb-0 disabled"><a class="page-link">...</a></li>
            @endif
        @endif

        <!-- لینک‌های صفحات اطراف صفحه فعلی -->
        @for ($page = max(1, $currentPage - $visiblePages); $page <= min($totalPages, $currentPage + $visiblePages); $page++)
            <li class="page-item mb-0 {{ $page == $currentPage ? 'active' : '' }}">
                <a class="page-link" href="{{ $item->appends(request()->query())->url($page) }}">{{ $page }}</a>
            </li>
        @endfor

        <!-- لینک صفحه آخر -->
        @if ($currentPage < $totalPages - $visiblePages)
            @if ($currentPage < $totalPages - ($visiblePages + 1))
                <li class="page-item mb-0 disabled"><a class="page-link">...</a></li>
            @endif
            <li class="page-item mb-0">
                <a class="page-link" href="{{ $item->url($totalPages) }}">{{ $totalPages }}</a>
            </li>
        @endif

        <!-- لینک صفحه بعدی -->
        @if ($item->hasMorePages())
            <li class="page-item mb-0">
                <a class="page-link" href="{{ $item->nextPageUrl() }}"><i class="fas fa-angle-double-left"></i></a>
            </li>
        @else
            <li class="page-item mb-0 disabled">
                <a class="page-link" href="#"><i class="fas fa-angle-double-left"></i></a>
            </li>
        @endif
    </ul>
</nav>

<style>
    .page-item.active .page-link {
        z-index: 3;
        color: #fff;
        background-color: #fbc22d;
        border-color: #fbc22d;
    }
    .page-link {
        color: #000000;
    }
</style>