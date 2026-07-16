@if ($paginator->hasPages())
    <nav role="navigation" class="flex justify-center mt-4">
        <ul class="inline-flex items-center -space-x-px">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li><span class="px-3 py-2 text-gray-400 bg-gray-100 rounded-l">Précédent</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}"
                        class="px-3 py-2 bg-white hover:bg-gray-100 border rounded-l">Précédent</a></li>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="px-3 py-2 text-gray-400">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="px-3 py-2 bg-indigo-500 text-white">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="px-3 py-2 hover:bg-gray-100">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}"
                        class="px-3 py-2 bg-white hover:bg-gray-100 border rounded-r">Suivant</a></li>
            @else
                <li><span class="px-3 py-2 text-gray-400 bg-gray-100 rounded-r">Suivant</span></li>
            @endif
        </ul>
    </nav>
@endif
