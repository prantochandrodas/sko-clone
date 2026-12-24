@extends('layouts.admin')
@section('title', ui($activation ? 'Organization activation and status' : 'Organization list'))
@section('content')
<div class="design-page" data-no-translate>
@include('admin.design.hero', ['title'=>$activation ? 'Organization activation and status' : 'Organization list'])
@include('admin.organizations.stats')
<form method="GET" class="design-toolbar"><input type="hidden" name="per_page" value="{{ pagination_per_page() }}"><input name="search" value="{{ request('search') }}" placeholder="{{ ui('Search organization name, acronym or code') }}"><label>{{ ui('Status') }}<select name="status"><option value="">{{ ui('All') }}</option>@foreach($statuses as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ui(ucfirst($status)) }}</option>@endforeach</select></label><label>{{ ui('Organization type') }}<select name="type"><option value="">{{ ui('All') }}</option>@foreach($organizationTypes as $organizationType)<option value="{{ $organizationType->code }}" @selected(request('type')===$organizationType->code)>{{ $organizationType->displayName() }}</option>@endforeach</select></label><button class="design-button"><i class="fa-solid fa-search"></i> {{ ui('Search') }}</button><a class="design-button light" href="{{ url()->current() }}">{{ ui('Reset') }}</a>@can('organizations.create')<a class="design-button green" href="{{ route('admin.organizations.create') }}">+ {{ ui('Add organization') }}</a>@endcan</form>
<div class="{{ $activation ? 'design-split' : '' }}"><section class="panel"><div class="design-table-wrap"><table class="design-table"><thead><tr><th>#</th><th>{{ ui('Organization name') }}</th><th>{{ ui('Code') }}</th><th>{{ ui('Organization type') }}</th><th>{{ ui('Established date') }}</th>{{-- <th>{{ ui('Units') }}</th> --}}<th>{{ ui('Status') }}</th><th>{{ ui('Actions') }}</th></tr></thead><tbody>
@forelse($organizations as $organization)<tr><td>{{ $organizations->firstItem()+$loop->index }}</td><td><div class="design-identity">@if($organization->logo_path)<img src="{{ asset($organization->logo_path) }}" alt="">@else<i class="fa-solid fa-book-open"></i>@endif<div><b>{{ $organization->displayName() }}</b><small>{{ $organization->name_en }}</small></div><span class="design-code">{{ $organization->acronym }}</span></div></td><td>{{ $organization->code }}</td><td>{{ $organization->organizationType?->displayName() }}</td><td>{{ system_date($organization->established_at) }}</td>{{-- <td>{{ system_number($organization->units_count) }}</td> --}}<td>@include('admin.design.status',['status'=>$organization->status])</td><td><div class="design-actions">@can('organizations.view')<a href="{{ route('admin.organizations.show',$organization) }}" title="{{ ui('View') }}"><i class="fa-solid fa-eye"></i></a>@endcan
@can('organizations.edit')<a href="{{ route('admin.organizations.edit',$organization) }}" title="{{ ui('Edit') }}"><i class="fa-solid fa-pen-to-square"></i></a>@endcan
@can('organizations.status')<a href="{{ route('admin.organizations.activation',['selected'=>$organization->id]) }}" title="{{ ui('Change status') }}"><i class="fa-solid fa-gear"></i></a>@endcan
@can('committees.create')<form method="POST" action="{{ route('admin.organizations.generate-committees', $organization) }}" data-confirm="{{ $organization->displayName() }} — কেন্দ্রীয়, জেলা ও উপজেলা/থানা কমিটি জেনারেট করতে চান?">@csrf<button type="submit" class="generate-committee-btn" title="Generate Committee"><i class="fa-solid fa-wand-magic-sparkles"></i> Generate Committee</button></form>@endcan
@can('organizations.delete')<form method="POST" action="{{ route('admin.organizations.destroy',$organization) }}" data-confirm="{{ ui('Delete this record?') }}">@csrf @method('DELETE')<button class="danger" title="{{ ui($organization->units_count > 0 ? 'Remove linked units before deleting' : 'Delete') }}" @disabled($organization->units_count > 0)><i class="fa-solid fa-trash-can"></i></button></form>@endcan</div></td></tr>
@empty<tr><td colspan="7" class="design-empty">{{ ui('No records found') }}</td></tr>@endforelse
</tbody></table></div><div class="design-pagination">{{ pagination_links($organizations) }}</div></section>
@if($activation)<aside class="design-aside"><section class="panel"><h2><i class="fa-solid fa-bolt"></i> {{ ui('Change organization status') }}</h2>
@if($selected)
<form method="GET" action="{{ route('admin.organizations.activation') }}" class="design-form"><input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
    @foreach(['search','status','type'] as $filter)
        @if(request()->filled($filter))<input type="hidden" name="{{ $filter }}" value="{{ request($filter) }}">@endif
    @endforeach
    <label for="activationOrganization">{{ ui('Organization') }}
        <select id="activationOrganization" name="selected" data-activation-organization>
            @if(!$organizations->getCollection()->contains('id', $selected->id))<option value="{{ $selected->id }}" selected>{{ $selected->displayName() }}</option>@endif
            @foreach($organizations as $item)<option value="{{ $item->id }}" @selected($item->id === $selected->id)>{{ $item->displayName() }} ({{ $item->code }})</option>@endforeach
        </select>
    </label>
    <noscript><button class="design-button light">{{ ui('Select') }}</button></noscript>
</form>
@endif
@if($selected)<form method="POST" class="design-form" action="{{ route('admin.organizations.status',$selected) }}">@csrf @method('PATCH')<h3>{{ $selected->displayName() }}</h3><label>{{ ui('Status') }}<select name="status">@foreach($statuses as $status)<option value="{{ $status }}" @selected(old('status',$selected->status)===$status)>{{ ui(ucfirst($status)) }}</option>@endforeach</select></label><label>{{ ui('Reason or comment') }}<textarea name="reason" maxlength="300">{{ old('reason') }}</textarea></label><button class="design-button">{{ ui('Update status') }}</button></form>@else<p class="design-empty">{{ ui('Select an organization using the settings icon') }}</p>@endif</section>
@if($selected)<section class="panel"><h2>{{ ui('Status history') }}</h2><div class="design-timeline">@forelse(array_reverse($selected->status_history ?? []) as $change)<article><b>{{ ui(ucfirst($change['to'])) }}</b><p>{{ $change['reason'] }}</p><small>{{ $change['by'] }} · {{ system_datetime($change['at']) }}</small></article>@empty<p>{{ ui('No history yet') }}</p>@endforelse</div></section>@endif</aside>@endif
</div></div>@include('admin.design.assets')
@endsection
