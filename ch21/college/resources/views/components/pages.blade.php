@props(['list'])
<p>
  @if ($list->previousPageUrl())
    <a href="{{ $list->previousPageUrl() }}">Previous</a>
  @endif
  Page {{ $list->currentPage() }} of {{ $list->lastPage() }} ({{ $list->total() }} found)
  @if ($list->nextPageUrl())
    <a href="{{ $list->nextPageUrl() }}">Next</a>
  @endif
</p>
