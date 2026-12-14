@php($paginationId='pagination-'.\Illuminate\Support\Str::uuid())
<div class="app-pagination" data-no-translate>
<p class="pagination-info">{{ ui('Showing :first to :last of :count records',['first'=>system_number($paginator->firstItem()??0),'last'=>system_number($paginator->lastItem()??0),'count'=>system_number($paginator->total())]) }}</p>
<nav class="pagination-shell" aria-label="{{ ui('Pagination') }}">
@if($paginator->onFirstPage())
<span class="pagination-arrow" aria-disabled="true" aria-label="{{ ui('Previous page') }}"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg></span>
@else
<a class="pagination-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ ui('Previous page') }}"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg></a>
@endif
<div class="pagination-pages">
@php($start=max(1,min($paginator->currentPage()-2,$paginator->lastPage()-4)))
@for($page=$start;$page<=min($paginator->lastPage(),$start+4);$page++)
@if($page===$paginator->currentPage())
<span class="current" aria-current="page" aria-label="{{ ui('Page') }} {{ system_number($page) }}">{{ system_number($page) }}</span>
@else
<a href="{{ $paginator->url($page) }}" aria-label="{{ ui('Page') }} {{ system_number($page) }}">{{ system_number($page) }}</a>
@endif
@endfor
</div>
@if($paginator->hasMorePages())
<a class="pagination-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ ui('Next page') }}"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m6 3 5 5-5 5"/></svg></a>
@else
<span class="pagination-arrow" aria-disabled="true" aria-label="{{ ui('Next page') }}"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m6 3 5 5-5 5"/></svg></span>
@endif
<form class="pagination-size" method="GET" action="{{ $paginator->path() }}">
@foreach(pagination_fields(\Illuminate\Support\Arr::except(pagination_query(),['per_page',$paginator->getPageName()])) as $field=>$value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
<select id="{{ $paginationId }}-size" data-pagination-size name="per_page" aria-label="{{ ui('Rows per page') }}">@foreach([10,25,50,100] as $size)<option value="{{ $size }}" @selected($paginator->perPage()===$size)>{{ system_number($size) }} / {{ ui('Page') }}</option>@endforeach</select>
<noscript><button>{{ ui('Apply') }}</button></noscript>
</form>
<form class="pagination-jump" method="GET" action="{{ $paginator->path() }}">
@foreach(pagination_fields(\Illuminate\Support\Arr::except(pagination_query(),[$paginator->getPageName()])) as $field=>$value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
<label for="{{ $paginationId }}-jump">{{ ui('Go to') }}</label><input id="{{ $paginationId }}-jump" name="{{ $paginator->getPageName() }}" data-pagination-jump type="number" min="1" max="{{ $paginator->lastPage() }}" inputmode="numeric" aria-label="{{ ui('Go to page') }}" required><span>{{ ui('Page') }}</span>
<noscript><button>{{ ui('Go') }}</button></noscript>
</form>
</nav>

</div>
