@foreach($nodes as $node)
<details class="design-tree-node" open><summary><i class="fa-solid {{ $node->level==='central'?'fa-house':'fa-folder-open' }}"></i> {{ $node->displayName() }} <small>{{ $node->code }}</small></summary>
<a class="design-tree-edit" href="{{ route('admin.units.hierarchy',['edit'=>$node->id,'organization_id'=>$node->organization_id]) }}">{{ ui('View unit') }}</a>
@if(isset($tree[$node->id]))@include('admin.units.tree',['nodes'=>$tree[$node->id],'tree'=>$tree])@endif</details>
@endforeach
