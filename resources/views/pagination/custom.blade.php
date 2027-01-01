@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Navigasi halaman">
        <div class="pagination-info">
            Menampilkan {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }} dari {{ $paginator->total() }} pengguna
        </div>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-link disabled" aria-disabled="true">&laquo; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-link" rel="prev">&laquo; Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-link disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-link active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-link" rel="next">Berikutnya &raquo;</a>
            @else
                <span class="page-link disabled" aria-disabled="true">Berikutnya &raquo;</span>
            @endif
        </div>
    </nav>
@else
    <div class="pagination">
        <div class="pagination-info">Menampilkan {{ $paginator->total() }} pengguna</div>
    </div>
@endif
