@php 
   /** @var $paginator \Illuminate\Pagination\LengthAwarePaginator; */
@endphp

<div class="flex justify-between mb-10 relative">
    @if($paginator->hasPages())
        {{-- @if ($paginator->onFirstPage())
            <span class="text-gray-400 text-[25px]" href=""><i class="fa-solid fa-angle-left"></i></span>
        @else
            <a class="text-gray-600 text-[25px]" href="{{ $paginator->previousPageUrl() }}"><i class="fa-solid fa-angle-left"></i></a>
        @endif --}}

        @if ($paginator->onLastPage())
            <span class="text-gray-400 text-[25px]" href="{{ $paginator->nextPageUrl() }}"><i class="fa-solid fa-angle-right"></i></span>
        @else
            <a class="text-gray-600 text-[25px] next-page absolute right-0" href="{{ $paginator->nextPageUrl() }}"><i class="fa-solid fa-angle-right"></i></a>
        @endif
    @endif    
</div>
