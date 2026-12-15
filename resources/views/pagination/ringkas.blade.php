<nav class="halaman" aria-label="Halaman">
    @if ($paginator->onFirstPage())<span class="hal mati">Sebelumnya</span>@else<a class="hal" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>@endif
    @foreach ($elements as $element)
        @if (is_string($element))<span class="hal mati">{{ $element }}</span>@endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())<span class="hal aktif" aria-current="page">{{ $page }}</span>@else<a class="hal" href="{{ $url }}">{{ $page }}</a>@endif
            @endforeach
        @endif
    @endforeach
    @if ($paginator->hasMorePages())<a class="hal" href="{{ $paginator->nextPageUrl() }}" rel="next">Selanjutnya</a>@else<span class="hal mati">Selanjutnya</span>@endif
</nav>
