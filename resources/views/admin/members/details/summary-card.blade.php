{{-- Top card of Member Details & History. Variables come from MemberController::membershipDetails() --}}
<section class="md-person-card md-details-card">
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
            <small><i class="fa-regular fa-id-card" aria-hidden="true"></i> {{ ui('Member code') }}: {{ $member->member_code }}</small>
            @if ($primaryApplication)
                <small><i class="fa-regular fa-address-card" aria-hidden="true"></i> {{ ui('Membership ID') }}: {{ $primaryApplication->code() }}</small>
            @endif
            @include('admin.membership-design.badge', ['state' => $member->status])
        </div>
    </div>
    <dl class="md-compact-facts">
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
        <div>
            <dt>{{ ui('Phone') }}</dt>
            <dd>{{ $member->phone ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Email') }}</dt>
            <dd>{{ $member->email ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Address') }}</dt>
            <dd>{{ $presentAddress ?: ui('Not provided') }}</dd>
        </div>
    </dl>
    <div class="md-person-metrics">
        <div>
            <i class="fa-solid fa-users" aria-hidden="true"></i>
            <strong>{{ system_number($applications->count()) }}</strong>
            <small>{{ ui('Total memberships') }}</small>
        </div>
        <div>
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            <strong>{{ system_number($approvedCount) }}</strong>
            <small>{{ ui('Approved') }}</small>
        </div>
        <div>
            <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>
            <strong>{{ system_money($totalPaid, 0) }}</strong>
            <small>{{ ui('Total payment') }}</small>
        </div>
        <div>
            <i class="fa-regular fa-clock" aria-hidden="true"></i>
            <strong class="md-metric-text">{{ $periodText }}</strong>
            <small>{{ ui('Membership period') }}</small>
        </div>
    </div>
</section>
