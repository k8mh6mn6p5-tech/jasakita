@if($items->hasPages())<div class="row pager">
@if($items->previousPageUrl())<a class="btn alt" href="{{ $items->previousPageUrl() }}"><x-i n="chevron-left"/> Kembali</a>@endif
<span>{{ $items->currentPage() }} / {{ $items->lastPage() }}</span>
@if($items->nextPageUrl())<a class="btn alt" href="{{ $items->nextPageUrl() }}">Lanjut <x-i n="chevron-right"/></a>@endif
</div>@endif
