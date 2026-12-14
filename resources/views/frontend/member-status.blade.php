@extends('layouts.sko')
@section('title', ui('Membership status'))
@push('styles')<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/member-profile.css') }}">@endpush
@section('content')
<main class="member-status-page container py-5"><section class="card border-0 shadow-sm p-4 p-md-5 text-center"><i class="fa-solid {{ $canCorrect ? 'fa-file-pen' : 'fa-hourglass-half' }} member-status-icon"></i><h1 class="h3 mt-3">{{ ui('Membership status') }}</h1><h2 class="h5">{{ $member->displayName() }}</h2><p class="text-muted">{{ $member->member_code }}</p><span class="badge {{ $canCorrect ? 'text-bg-warning' : 'text-bg-secondary' }} align-self-center">{{ ui(ucfirst($canCorrect ? 'correction' : $member->status)) }}</span><p class="mt-3">{{ ui($canCorrect ? 'Correction has been requested. Update your information and submit it for review' : 'Your account is restricted until your membership is approved') }}</p>
@if($canCorrect)<a class="btn btn-primary align-self-center" href="{{ route('frontend.profile.edit') }}"><i class="fa-solid fa-pen-to-square"></i> {{ ui('Update my information') }}</a>@endif
</section>
@if($applications->isNotEmpty())<section class="card border-0 shadow-sm p-4 mt-4"><h2 class="h5 mb-3">{{ ui('Organization application status') }}</h2>@foreach($applications as $application)<div class="member-status-application"><div><b>{{ $application->organization->displayName() }}</b><small class="d-block text-muted">{{ $application->code() }}</small></div><span class="badge {{ $application->application_status === 'approved' ? 'text-bg-success' : ($application->application_status === 'correction' ? 'text-bg-warning' : 'text-bg-secondary') }}">{{ ui(ucfirst(str_replace('-',' ',$application->application_status))) }}</span>@if($application->application_status === 'correction' && $application->review_note)<p class="w-100 mb-0 text-muted mt-2">{{ $application->review_note }}</p>@endif</div>@endforeach</section>@endif
</main>
@endsection
