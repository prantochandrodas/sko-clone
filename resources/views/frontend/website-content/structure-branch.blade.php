@if(isset($branchLevels[$branchIndex]))
@php($branchLevel = $branchLevels[$branchIndex])
<li><div class="tree-node {{ $branchIndex===0 ? 'root' : 'child' }}"><i class="{{ $branchLevel->iconClass('fa-users') }}"></i> {{ $branchLevel->localized('title') }}</div>
@if(isset($branchLevels[$branchIndex+1]))<ul class="tree-branch">@include('frontend.website-content.structure-branch',['branchLevels'=>$branchLevels,'branchIndex'=>$branchIndex+1])</ul>@endif
</li>
@endif
