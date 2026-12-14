@forelse($items as $item)
<label class="user-access-item" data-item><input type="checkbox" name="{{ $field }}[]" value="{{ $item->id }}" @checked(in_array($item->id,$selectedIds,true))><span><b>{{ $item->displayName() }}</b><small>{{ $item->code }} @if($group==='units') &middot; {{ $item->organization?->acronym }} @elseif($item->parent) &middot; {{ $item->parent->displayName() }} @endif</small></span></label>
@empty
<p class="user-picker-empty">{{ ui($emptyMessage ?? 'No records found') }}</p>
@endforelse
