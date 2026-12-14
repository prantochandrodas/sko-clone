<div class="member-profile">
<div class="member-profile-banner">
<div class="member-profile-photo">
@if($member->photo_path)<img src="{{ asset($member->photo_path) }}" alt="{{ $member->displayName() }}">@else<span aria-hidden="true">{{ mb_substr($member->name_bn,0,1) }}</span>@endif
</div>
<div class="member-profile-identity"><span class="member-profile-code"><i class="fa-solid fa-id-card" aria-hidden="true"></i>{{ $member->member_code }}</span><h2>{{ $member->name_bn }}</h2><p>{{ $member->name_en }}</p><div class="member-profile-tags">@if($member->profession)<span>{{ $member->profession->displayName() }}</span>@endif @if($member->designation)<span>{{ $member->designation->displayName() }}</span>@endif</div></div>
<div class="member-profile-contact">@if($member->phone)<span><i class="fa-solid fa-phone" aria-hidden="true"></i>{{ $member->phone }}</span>@endif @if($member->email)<span><i class="fa-regular fa-envelope" aria-hidden="true"></i>{{ $member->email }}</span>@endif @if($member->organizationNames())<span><i class="fa-solid fa-building-columns" aria-hidden="true"></i>{{ $member->organizationNames() }}</span>@endif</div>
</div>
@php($sections=[
['Personal information','fa-user',['Name (Bangla)'=>$member->name_bn,'Name (English)'=>$member->name_en,'Father name'=>$member->father_name,'Mother name'=>$member->mother_name,'Birth date'=>$member->birth_date?system_date($member->birth_date):null,'Gender'=>$member->gender?ui(ucfirst($member->gender)):null,'Blood group'=>$member->blood_group,'National ID'=>$member->nid]],
['Identity & contact','fa-address-card',['Phone'=>$member->phone,'WhatsApp number'=>$member->whatsapp,'Email'=>$member->email,'Present address'=>$member->address,'Permanent address'=>$member->permanent_address]],
['Geography and units','fa-location-dot',['Division'=>$member->division?->displayName(),'District'=>$member->district?->displayName(),'Upazila'=>$member->upazila?->displayName(),'Metropolitan'=>$member->metropolitan?->displayName()]],
['Education','fa-graduation-cap',['Highest qualification'=>$member->qualification,'Institution'=>$member->institution]],
['Profession','fa-briefcase',['Profession'=>$member->profession?->displayName(),'Designation'=>$member->designation?->displayName(),'Workplace'=>$member->workplace,'Work Experience'=>$member->work_experience]],
['Organization & membership','fa-users',['Organization & membership'=>$member->membershipSummary(),'Registration date'=>system_datetime($member->created_at)]],
])
<div class="member-profile-grid">
@foreach($sections as [$title,$icon,$fields])
<section class="member-profile-section"><h3><i class="fa-solid {{ $icon }}" aria-hidden="true"></i>{{ ui($title) }}</h3><dl>@foreach($fields as $label=>$value)<div><dt>{{ ui($label) }}</dt><dd class="{{ filled($value)?'':'member-profile-empty' }}">{{ filled($value)?$value:ui('Not provided') }}</dd></div>@endforeach</dl></section>
@endforeach
</div>
@if($member->nid_softcopy_path)<section class="member-profile-document"><div><i class="fa-regular fa-file-lines" aria-hidden="true"></i><b>{{ ui('NID softcopy') }}</b></div><a class="md-button" href="{{ asset($member->nid_softcopy_path) }}" target="_blank" rel="noopener">{{ ui('View document') }} <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></section>@endif
</div>
