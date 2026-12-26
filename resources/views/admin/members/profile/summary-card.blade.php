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
