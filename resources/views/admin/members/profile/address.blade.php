<section class="md-panel">
    <h2><i class="fa-solid fa-location-dot" aria-hidden="true"></i>{{ ui('Address') }}</h2>
    <dl class="md-facts">
        <div>
            <dt>{{ ui('Division') }}</dt>
            <dd>{{ $member->division?->displayName() ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('District') }}</dt>
            <dd>{{ $member->district?->displayName() ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Upazila') }}</dt>
            <dd>{{ $member->upazila?->displayName() ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Metropolitan') }}</dt>
            <dd>{{ $member->metropolitan?->displayName() ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Present address') }}</dt>
            <dd>{{ $presentAddress ?: ui('Not provided') }}
            </dd>
        </div>
        <div>
            <dt>{{ ui('Permanent address') }}</dt>
            <dd>{{ $permanentAddress ?: ui('Not provided') }}
            </dd>
        </div>
    </dl>
</section>
