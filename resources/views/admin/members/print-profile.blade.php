<section class="print-profile-banner">
<div class="print-profile-photo">@php($photo=\App\Helpers\MemberPdf::imageData($member->photo_path))@if($photo)<img src="{{ $photo }}" alt="{{ $member->displayName() }}">@else<span>{{ mb_substr($member->name_bn,0,1) }}</span>@endif</div>
<div class="print-profile-name"><h3>{{ $member->name_bn }}</h3><p>{{ $member->name_en }}</p><b>{{ $member->designation?->displayName()??ui('Not provided') }}</b><small>{{ $member->workplace }}</small></div>
<div class="print-profile-id"><span>{{ ui('Member code') }}</span><strong>{{ $member->member_code }}</strong><small>{{ ui('Registration date') }}</small><b>{{ system_date($member->created_at) }}</b></div>
</section>
@php($sections=[
['Personal information',['Father name'=>$member->father_name,'Mother name'=>$member->mother_name,'Birth date'=>$member->birth_date?system_date($member->birth_date):null,'Gender'=>$member->gender?ui(ucfirst($member->gender)):null,'Blood group'=>$member->blood_group,'National ID'=>$member->nid]],
['Contact information',['Phone'=>$member->phone,'WhatsApp number'=>$member->whatsapp,'Email'=>$member->email,'Present address'=>$member->address,'Permanent address'=>$member->permanent_address]],
['Geography and units',['Division'=>$member->division?->displayName(),'District'=>$member->district?->displayName(),'Upazila'=>$member->upazila?->displayName(),'Metropolitan'=>$member->metropolitan?->displayName()]],
['Education',['Highest qualification'=>$member->qualification,'Institution'=>$member->institution]],
['Profession',['Profession'=>$member->profession?->displayName(),'Designation'=>$member->designation?->displayName(),'Workplace'=>$member->workplace,'Work Experience'=>$member->work_experience]],
['Organization & membership',['Organization & membership'=>$member->membershipSummary(),'Registration date'=>system_date($member->created_at),'NID softcopy'=>ui($member->nid_softcopy_path?'Attached':'Not provided')]],
])
<div class="print-profile-grid">@foreach($sections as [$title,$fields])<section class="print-profile-section"><h4><span>{{ system_number($loop->iteration) }}</span>{{ ui($title) }}</h4><dl>@foreach($fields as $label=>$value)<div><dt>{{ ui($label) }}</dt><dd class="{{ filled($value)?'':'empty-value' }}">{{ filled($value)?$value:ui('Not provided') }}</dd></div>@endforeach</dl></section>@endforeach</div>
<div class="report-signatures"><div><span></span><b>{{ ui('Member signature') }}</b></div><div><span></span><b>{{ ui('Verified by') }}</b></div></div>
