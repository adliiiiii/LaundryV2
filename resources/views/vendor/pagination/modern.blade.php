@if ($paginator->hasPages())
    @php
        $start = max(1, $paginator->currentPage() - 1);
        $end = min($paginator->lastPage(), $paginator->currentPage() + 1);
        $pages = [];

        if ($start > 1) {
            $pages[] = 1;
            if ($start > 2) {
                $pages[] = '...';
            }
        }

        for ($page = $start; $page <= $end; $page++) {
            $pages[] = $page;
        }

        if ($end < $paginator->lastPage()) {
            if ($end < $paginator->lastPage() - 1) {
                $pages[] = '...';
            }
            $pages[] = $paginator->lastPage();
        }
    @endphp

    <nav class="pager" role="navigation" aria-label="Navigasi halaman">
        <p class="pager-info">
            Menampilkan <b>{{ $paginator->firstItem() }}</b>&ndash;<b>{{ $paginator->lastItem() }}</b>
            dari <b>{{ $paginator->total() }}</b>
        </p>

        <div class="pager-controls">
            @if ($paginator->onFirstPage())
                <span class="pager-btn is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </span>
            @else
                <a class="pager-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </a>
            @endif

            <div class="pager-pages">
                @foreach ($pages as $page)
                    @if ($page === '...')
                        <span class="pager-gap">&hellip;</span>
                    @elseif ($page == $paginator->currentPage())
                        <span class="pager-page is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pager-page" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a class="pager-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            @else
                <span class="pager-btn is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
