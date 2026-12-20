@extends('layouts.member', ['pageTitle' => ui('Service requests and complaints')])

@section('content')
<div class="page requests-page">
    <section class="panel" style="padding:24px;margin-bottom:20px">
        <h1>{{ ui('Service requests and complaints') }}</h1>
        <p>{{ ui('Submit a service request or complaint and follow its review status here.') }}</p>
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('member.requests.store') }}">
            @csrf
            <div class="field"><label for="request-type">{{ ui('Request type') }}</label><select id="request-type" name="type" class="js-select2" required>@foreach (['service' => 'Service request', 'complaint' => 'Complaint', 'welfare' => 'Welfare assistance', 'other' => 'Other'] as $value => $label)<option value="{{ $value }}" @selected(old('type', 'service') === $value)>{{ ui($label) }}</option>@endforeach</select></div>
            <div class="field"><label for="request-organization">{{ ui('Organization') }}</label><select id="request-organization" name="organization_id" class="js-select2"><option value="">{{ ui('Select') }}</option>@foreach ($member->organizations as $organization)<option value="{{ $organization->id }}" @selected((string) old('organization_id') === (string) $organization->id)>{{ $organization->displayName() }}</option>@endforeach</select></div>
            <div class="field"><label for="request-subject">{{ ui('Subject') }}</label><input id="request-subject" class="input" name="subject" value="{{ old('subject') }}" maxlength="255" required></div>
            <div class="field"><label for="request-details">{{ ui('Details') }}</label><textarea id="request-details" class="textarea" name="details" rows="5" maxlength="5000" required>{{ old('details') }}</textarea></div>
            <button class="btn btn--primary" type="submit"><i class="fa-solid fa-paper-plane"></i> {{ ui('Submit request') }}</button>
        </form>
    </section>
    <section class="panel" style="padding:24px"><h2>{{ ui('My submitted requests') }}</h2><div class="table-responsive"><table class="table">
        <thead><tr><th>#</th><th>{{ ui('Request') }}</th><th>{{ ui('Organization') }}</th><th>{{ ui('Date') }}</th><th>{{ ui('Status') }}</th><th>{{ ui('Admin note') }}</th></tr></thead><tbody>
            @forelse ($requests as $requestItem)
                <tr><td>{{ system_number($requests->firstItem() + $loop->index) }}</td><td><strong>{{ $requestItem->subject }}</strong><small class="d-block">{{ ui($requestItem->type) }}</small><small class="d-block">{{ $requestItem->details }}</small></td><td>{{ $requestItem->organization?->displayName() ?? '—' }}</td><td>{{ system_datetime($requestItem->created_at) }}</td><td><span class="badge text-bg-{{ in_array($requestItem->status, ['completed'], true) ? 'success' : (in_array($requestItem->status, ['rejected'], true) ? 'danger' : 'warning') }}">{{ ui($requestItem->status) }}</span></td><td>{{ $requestItem->admin_note ?: '—' }}</td></tr>
            @empty
                <tr><td colspan="6" class="text-center">{{ ui('No requests submitted yet') }}</td></tr>
            @endforelse
        </tbody></table></div>{{ pagination_links($requests) }}</section>
</div>
@endsection
