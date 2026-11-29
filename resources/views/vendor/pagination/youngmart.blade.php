@if ($paginator->hasPages())
    <nav class="ym-pagination" role="navigation" aria-label="Navigasi halaman">

        <p class="ym-pagination-info">
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }}
            dari {{ $paginator->total() }} hasil
        </p>

        <ul class="ym-pagination-list">

            {{-- Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <li><span class="ym-page is-disabled" aria-disabled="true">&lsaquo; Sebelumnya</span></li>
            @else
                <li><a class="ym-page" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Sebelumnya</a></li>
            @endif

            {{-- Nomor halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="ym-page is-dots">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="ym-page is-active" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li><a class="ym-page" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Berikutnya --}}
            @if ($paginator->hasMorePages())
                <li><a class="ym-page" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &rsaquo;</a></li>
            @else
                <li><span class="ym-page is-disabled" aria-disabled="true">Berikutnya &rsaquo;</span></li>
            @endif

        </ul>
    </nav>
@endif