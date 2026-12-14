@extends('layouts.sko')
@section('title', ui('My member profile'))
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/member-profile.css') }}">
@endpush
@section('content')
<main class="member-account-page container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1 class="h3">{{ ui('My member profile') }}</h1><p class="text-muted mb-0">{{ ui('শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ') }}</p></div><form method="POST" action="{{ route('frontend.logout') }}">@csrf<button class="btn btn-outline-danger"><i class="fa-solid fa-right-from-bracket"></i> {{ ui('Logout') }}</button></form></div>
    <div class="row g-4"><aside class="col-lg-4"><section class="card border-0 shadow-sm p-4 text-center h-100">
        @if($member->photo_path)<img class="member-account-photo mx-auto mb-3" src="{{ asset($member->photo_path) }}" alt="{{ $member->displayName() }}">@endif
        <h2 class="h4">{{ $member->displayName() }}</h2><p>{{ $member->member_code }}</p><span class="badge {{ $member->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }} align-self-center">{{ ui(ucfirst($member->status)) }}</span>
        @if($member->status === 'pending')<p class="text-muted mt-3">{{ ui('Your membership is awaiting approval') }}</p>@endif
        <dl class="text-start mt-4"><dt>{{ ui('Email') }}</dt><dd>{{ $member->user->email }}</dd><dt>{{ ui('Username') }}</dt><dd>{{ $member->user->username }}</dd><dt>{{ ui('Registration date') }}</dt><dd>{{ system_datetime($member->created_at) }}</dd></dl>
    </section></aside><div class="col-lg-8">
@php($sections = [
    'Personal information' => ['Name (Bangla)'=>$member->name_bn,'Name (English)'=>$member->name_en,'Father name'=>$member->father_name,'Mother name'=>$member->mother_name,'Gender'=>$member->gender ? ui(ucfirst($member->gender)) : null,'Birth date'=>$member->birth_date ? system_date($member->birth_date) : null,'Blood group'=>$member->blood_group,'National ID'=>$member->nid,'Phone'=>$member->phone,'WhatsApp number'=>$member->whatsapp,'Email'=>$member->email],
    'Education and profession' => ['Highest qualification'=>$member->qualification,'Institution'=>$member->institution,'Profession'=>$member->profession?->displayName(),'Designation'=>$member->designation?->displayName(),'Workplace'=>$member->workplace,'Work Experience'=>$member->work_experience,'Index number'=>$member->index_number,'Employment status'=>$member->job_status ? ui(ucfirst($member->job_status)) : null],
    'Present address' => ['Ward / village'=>$member->present_village,'Post office'=>$member->present_post_office,'Division'=>$member->division?->displayName(),'District'=>$member->district?->displayName(),'Metropolitan'=>$member->metropolitan?->displayName(),'Upazila'=>$member->upazila?->displayName(),'Address'=>$member->address],
    'Permanent address' => ['Ward / village'=>$member->permanent_village,'Post office'=>$member->permanent_post_office,'Division'=>$member->permanentDivision?->displayName(),'District'=>$member->permanentDistrict?->displayName(),'Metropolitan'=>$member->permanentMetropolitan?->displayName(),'Upazila'=>$member->permanentUpazila?->displayName(),'Address'=>$member->permanent_address],
    'Organization & membership' => ['Organization & membership'=>$member->membershipSummary(),'Current organizational position'=>$member->current_organizational_post,'Previous organizational position'=>$member->previous_organizational_post],
])
@foreach($sections as $title=>$fields)
<section class="card border-0 shadow-sm p-4 mb-4"><h2 class="h5 text-primary mb-3">{{ ui($title) }}</h2><dl class="row mb-0">@foreach($fields as $label=>$value)<div class="col-md-6 mb-3"><dt class="small text-muted">{{ ui($label) }}</dt><dd class="mb-0">{{ filled($value) ? $value : ui('Not provided') }}</dd></div>@endforeach</dl></section>
@endforeach
@if($member->nid_softcopy_path)<section class="card border-0 shadow-sm p-4"><h2 class="h5">{{ ui('NID softcopy') }}</h2><a href="{{ asset($member->nid_softcopy_path) }}" target="_blank" rel="noopener">{{ ui('View document') }}</a></section>@endif
    </div></div>
</main>
@endsection
