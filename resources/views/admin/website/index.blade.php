@extends('layouts.admin')
@section('title', ui(\App\Models\WebsiteItem::TYPES[$type]))
@section('content')
<div class="design-page" data-no-translate>
@include('admin.design.hero', ['title'=>\App\Models\WebsiteItem::TYPES[$type],'section'=>'Website','subtitle'=>'Manage homepage content in Bangla and English','icon'=>'fa-globe'])
<div class="design-toolbar">
@foreach(\App\Models\WebsiteItem::viewableTypes() as $kind=>$label)<a class="design-button {{ $type===$kind ? '' : 'light' }}" href="{{ route('admin.website-items.index',['type'=>$kind]) }}">{{ ui($label) }}</a>@endforeach
@can('central-instructions.view')<a class="design-button light" href="{{ route('admin.central-instructions.index') }}">{{ ui('Central instructions') }}</a>@endcan
@can('central-instruction-categories.view')<a class="design-button light" href="{{ route('admin.central-instruction-categories.index') }}">{{ ui('Central instruction categories') }}</a>@endcan
@can('website.create')<a class="design-button green" href="{{ route('admin.website-items.create',['type'=>$type]) }}">+ {{ ui('Add website content') }}</a>@endcan
@if($type==='central-inst')@can('central-instructions.create')<a class="design-button green" href="{{ route('admin.central-instructions.create') }}">+ {{ ui('Add central instruction') }}</a>@endcan @endif
</div>
<section class="panel"><div class="design-table-wrap"><table class="design-table"><thead><tr><th>{{ ui('Sort order') }}</th><th>{{ ui('Preview') }}</th><th>{{ ui('Name (Bangla)') }}</th><th>{{ ui('Name (English)') }}</th><th>{{ ui('Status') }}</th><th>{{ ui('Actions') }}</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ system_number($item->sort_order) }}</td><td>@if($item->image_path)<img src="{{ asset($item->image_path) }}" alt="{{ $item->title_en }}" width="120" height="50" style="object-fit:cover;border-radius:8px">@else<i class="{{ $item->iconClass('fa-link') }}"></i>@endif</td><td>{{ $item->title_bn }}@if(in_array($type,['about','contact','history','org-structure','constitution','chairman','associate-orgs','edu-resources','central-inst','committee-dir']))<br><small>{{ ui((match($type){'committee-dir'=>\App\Models\WebsiteItem::COMMITTEE_DIRECTORY_SECTIONS,'central-inst'=>\App\Models\WebsiteItem::CENTRAL_INSTRUCTION_SECTIONS,'edu-resources'=>\App\Models\WebsiteItem::EDUCATIONAL_RESOURCE_SECTIONS,'associate-orgs'=>\App\Models\WebsiteItem::ASSOCIATE_ORG_SECTIONS,'chairman'=>\App\Models\WebsiteItem::CHAIRMAN_SECTIONS,'constitution'=>\App\Models\WebsiteItem::CONSTITUTION_SECTIONS,'about'=>\App\Models\WebsiteItem::ABOUT_SECTIONS,'org-structure'=>\App\Models\WebsiteItem::STRUCTURE_SECTIONS,'history'=>\App\Models\WebsiteItem::HISTORY_SECTIONS,default=>\App\Models\WebsiteItem::CONTACT_SECTIONS})[$item->settings['group'] ?? ''] ?? '') }}</small>@endif</td><td>{{ $item->title_en }}</td><td>{{ ui($item->is_active ? 'Active' : 'Inactive') }}</td><td><div class="design-actions">
@can('website.edit')<a href="{{ route('admin.website-items.edit', [$item, 'type'=>$type]) }}" title="{{ ui('Edit') }}"><i class="fa-solid fa-pen-to-square"></i></a>@endcan
@can('website.delete')<form method="POST" action="{{ route('admin.website-items.destroy',$item) }}" data-confirm="{{ ui('Delete this record?') }}">@csrf @method('DELETE')<button class="danger" title="{{ ui('Delete') }}"><i class="fa-solid fa-trash-can"></i></button></form>@endcan
</div></td></tr>@empty<tr><td colspan="6" class="design-empty">{{ ui('No records found') }}</td></tr>@endforelse
</tbody></table></div>{{ pagination_links($items) }}</section></div>
@include('admin.design.assets')
@endsection
