@if($listings->hasPages())
<div class="pagination">
@if($listings->previousPageUrl())<a href="{{ $listings->previousPageUrl() }}">আগের পাতা</a>@else<span></span>@endif
<span>{{ $listings->currentPage() }} / {{ $listings->lastPage() }}</span>
@if($listings->nextPageUrl())<a href="{{ $listings->nextPageUrl() }}">পরের পাতা</a>@else<span></span>@endif
</div>
@endif
