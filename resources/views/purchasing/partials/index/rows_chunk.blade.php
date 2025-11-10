<tbody id="itemBody">
    @foreach ($items as $it)
        @include('items.partials.row', ['it' => $it])
    @endforeach
</tbody>
<div id="nextPageUrl" data-url="{{ $items->nextPageUrl() }}"></div>
