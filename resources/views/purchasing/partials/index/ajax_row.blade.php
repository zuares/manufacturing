<tbody id="itemBody">
    @foreach ($items as $it)
        @include('items.partials.index.row', ['it' => $it])
    @endforeach
</tbody>

{{-- Penanda next page untuk JS --}}
<div id="nextPageUrl" data-url="{{ $items->hasMorePages() ? $items->nextPageUrl() : '' }}"></div>
