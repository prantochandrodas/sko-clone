{{-- Reports tab. Needs: $organizations, $byOrganization, $byType, $membershipTypes --}}
@php($maxTotal = max(1, (int) $byOrganization->max(), (int) $byType->max()))

<div class="md-two">
    <section class="md-panel">
        <h2><i class="fa-solid fa-sitemap" aria-hidden="true"></i>{{ ui('Memberships by organization') }}</h2>
        <div class="md-report-bars">
            @forelse ($byOrganization as $organizationId => $total)
                @php($organization = $organizations->firstWhere('id', $organizationId))
                <div>
                    <b>{{ $organization?->acronym ?: $organization?->displayName() ?: ui('Not provided') }}</b>
                    <span style="--bar:{{ round($total / $maxTotal * 100) }}%"></span>
                    <strong>{{ system_number($total) }}</strong>
                </div>
            @empty
                <p class="md-empty">{{ ui('No records found') }}</p>
            @endforelse
        </div>
    </section>

    <section class="md-panel">
        <h2><i class="fa-solid fa-id-card" aria-hidden="true"></i>{{ ui('Memberships by type') }}</h2>
        <div class="md-report-bars">
            @forelse ($byType as $type => $total)
                <div>
                    <b>{{ $type ? membership_type_name($type) : ui('Not provided') }}</b>
                    <span style="--bar:{{ round($total / $maxTotal * 100) }}%"></span>
                    <strong>{{ system_number($total) }}</strong>
                </div>
            @empty
                <p class="md-empty">{{ ui('No records found') }}</p>
            @endforelse
        </div>
    </section>
</div>
