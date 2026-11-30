<nav class="mt-6 flex flex-wrap items-center gap-2" aria-label="Klinik arama sayfaları">
    <p class="me-auto hidden px-2 text-sm sm:block">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} / {{ $paginator->total() }} klinik</p>

    @if ($paginator->previousPageUrl())
        <x-directory.button :href="$paginator->previousPageUrl()" variant="secondary" rel="prev">
            Önceki sayfa
        </x-directory.button>
    @endif

    <span class="px-2 text-sm sm:hidden">Sayfa {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

    <ul class="hidden flex-wrap items-center gap-2 sm:flex">
        @foreach ($elements as $element)
            @if (is_string($element))
                <li aria-hidden="true">{{ $element }}</li>
            @else
                @foreach ($element as $page => $url)
                    <li>
                        @if ($page === $paginator->currentPage())
                            <span class="directory-badge" aria-current="page"><span class="sr-only">Sayfa </span>{{ $page }}</span>
                        @else
                            <x-directory.button :href="$url" variant="secondary" aria-label="Sayfa {{ $page }}">{{ $page }}</x-directory.button>
                        @endif
                    </li>
                @endforeach
            @endif
        @endforeach
    </ul>

    @if ($paginator->nextPageUrl())
        <x-directory.button :href="$paginator->nextPageUrl()" variant="secondary" rel="next">
            Sonraki sayfa
        </x-directory.button>
    @endif
</nav>
