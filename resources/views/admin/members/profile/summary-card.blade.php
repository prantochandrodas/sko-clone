<section class="md-person-card">
    <div class="md-person-identity">
        @if ($member->photo_path)
            <img class="md-avatar-photo" src="{{ asset($member->photo_path) }}" alt="{{ $member->displayName() }}">
        @else
            @include('admin.membership-design.avatar', [
                'person' => ['id' => $member->id, 'name_en' => $member->name_en ?: $member->name_bn],
                'large' => true,
            ])
        @endif
        <div>
            <h2>{{ $member->name_bn }}</h2>
            <strong>{{ $member->name_en }}</strong>
            <span class="md-person-tag">{{ $member->profession?->displayName() ?: ui('Registered member') }}</span>
            <small>{{ ui('Member code') }}: {{ $member->member_code }}</small>
            @if ($member->designation)
                <small>{{ ui('Designation') }}: {{ $member->designation->displayName() }}</small>
            @endif
            @include('admin.membership-design.badge', ['state' => $member->status])
            @if (request()->routeIs('admin.member.show'))
                @can('persons.edit')
                    <form method="POST" action="{{ route('admin.members.status.update', $member->id) }}" class="d-flex gap-2 mt-2">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select form-select-sm w-auto" aria-label="{{ ui('Member status') }}">
                            @foreach (\App\Models\Member::STATUSES as $status)
                                <option value="{{ $status }}" @selected($member->status === $status)>{{ ui(ucfirst($status)) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="md-button md-small md-success">অবস্থা পরিবর্তন</button>
                    </form>
                    @if (session('success'))
                        <small class="d-block text-success">{{ session('success') }}</small>
                    @endif
                @endcan
            @endif
        </div>
    </div>
    <dl class="md-compact-facts">
        @if ($showMembership ?? true)
            <div>
                <dt>{{ ui('Organization') }}</dt>
                <dd>{{ $member->organizationNames() ?: ui('Not provided') }}</dd>
            </div>
            <div>
                <dt>{{ ui('Membership type') }}</dt>
                <dd>{{ $primaryMemberType ? membership_type_name($primaryMemberType) : ui('Not provided') }}</dd>
            </div>
            <div>
                <dt>{{ ui('Validity period') }}</dt>
                <dd>{{ $validityText }}</dd>
            </div>
        @endif
        @if (filled($member->phone))
            <div>
                <dt>{{ ui('Phone') }}</dt>
                <dd>{{ $member->phone }}</dd>
            </div>
        @endif
        @if (filled($member->email))
            <div>
                <dt>{{ ui('Email') }}</dt>
                <dd>{{ $member->email }}</dd>
            </div>
        @endif
    </dl>
    <div class="md-person-metrics">
        <div><i class="fa-solid fa-users"
                aria-hidden="true"></i><strong>{{ system_number($applications->count()) }}</strong><small>{{ ui('Memberships') }}</small>
        </div>
        <div><i class="fa-solid fa-circle-check"
                aria-hidden="true"></i><strong>{{ system_number($approvedCount) }}</strong><small>{{ ui('Approved') }}</small>
        </div>
        <div><i class="fa-solid fa-folder-open"
                aria-hidden="true"></i><strong>{{ system_number($documentCount) }}</strong><small>{{ ui('Documents') }}</small>
        </div>
    </div>
</section>
