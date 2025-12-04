@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-center items-center space-x-1 mt-6">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="flex items-center justify-center w-9 h-9 bg-gray-200 text-gray-400 rounded-full cursor-not-allowed">
                &lt;
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                class="flex items-center justify-center w-9 h-9 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-300 transition">
                &lt;
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="w-9 h-9 flex items-center justify-center text-gray-500">...</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span
                            class="flex items-center justify-center w-9 h-9 bg-blue-600 text-white rounded-full shadow-md transition transform scale-105">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                            class="flex items-center justify-center w-9 h-9 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-300 transition">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                class="flex items-center justify-center w-9 h-9 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-300 transition">
                &gt;
            </a>
        @else
            <span class="flex items-center justify-center w-9 h-9 bg-gray-200 text-gray-400 rounded-full cursor-not-allowed">
                &gt;
            </span>
        @endif
    </nav>
@endif
