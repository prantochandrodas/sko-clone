{{-- Right-hand panel. Needs: $selected (a MembershipApplication with member and organization, or null) --}}
<aside class="md-stack" id="membership-summary">
    @if (! $selected)
        <section class="md-panel"><p class="md-empty">{{ ui('No records found') }}</p></section>
    @else
        @php($member = $selected->member)
        @php($status = $selected->membershipStatus())
        @php($memberStatus = $member->status)
        <section class="md-panel">
            <h2>{{ ui('Member details') }}</h2>
            <div class="md-name-cell">
                <span class="md-avatar md-avatar-{{ $member->id % 5 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr((string) ($member->name_en ?: $member->name_bn), 0, 1)) }}</span>
                <div>
                    <b>{{ $member->name_bn }}</b>
                    <small>{{ $member->name_en }}</small>
                    <small>{{ $member->member_code }}</small>
                    <small>{{ $selected->organization?->acronym ?: $selected->organization?->displayName() }}</small>
                </div>
            </div>
        </section>

        <section class="md-panel">
            <h2>{{ ui('Membership status') }}</h2>
            <div class="md-membership-state">
                @if ($status) @include('admin.membership-design.badge', ['state' => $status]) @endif
                <p>{{ ui('Valid until') }}</p>
                <strong>{{ $selected->expires_at ? system_date($selected->expires_at) : ui('Not provided') }}</strong>
            </div>
            <dl class="md-facts">
                <div><dt>{{ ui('Start date') }}</dt><dd>{{ $selected->starts_at ? system_date($selected->starts_at) : ui('Not provided') }}</dd></div>
                <div><dt>{{ ui('Expiry date') }}</dt><dd>{{ $selected->expires_at ? system_date($selected->expires_at) : ui('Not provided') }}</dd></div>
            </dl>

            @if ($errors->any())
                <small class="md-error">{{ $errors->first() }}</small>
            @endif

            @php($canRenew = auth()->user()?->can('membership-applications.decide') && $selected->application_status === 'approved' && $selected->member_type !== 'life' && $memberStatus !== 'cancelled')
            @php($canChangeMember = auth()->user()?->can('persons.edit'))
            @if ($canRenew || $canChangeMember)
                <form method="POST" action="{{ route('admin.memberships.status.update', $selected->id) }}">
                    @csrf
                    <label class="md-field">{{ ui('Remarks (optional)') }}
                        <input name="remarks" maxlength="500">
                    </label>
                    <div class="md-button-stack">
                        @if ($canRenew)
                            <button class="md-button md-success" name="action" value="renew">{{ ui('Renew membership') }}</button>
                        @endif
                        @if ($canChangeMember && ! in_array($memberStatus, ['suspended', 'cancelled'], true))
                            <button class="md-button" name="action" value="suspend" onclick="return confirm(@js(ui('Are you sure?')))">{{ ui('Suspend') }}</button>
                        @endif
                        @if ($canChangeMember && in_array($memberStatus, ['suspended', 'cancelled'], true))
                            <button class="md-button" name="action" value="reactivate" onclick="return confirm(@js(ui('Are you sure?')))">{{ ui('Reactivate') }}</button>
                        @endif
                        @if ($canChangeMember && $memberStatus !== 'cancelled')
                            <button class="md-button md-danger-outline" name="action" value="cancel" onclick="return confirm(@js(ui('Are you sure?')))">{{ ui('Cancel membership') }}</button>
                        @endif
                    </div>
                </form>
            @endif
        </section>

        <section class="md-panel">
            <h2>{{ ui('Status history') }}</h2>
            @php($history = collect($selected->review_history ?? [])->reverse())
            @if ($history->isEmpty())
                <p class="md-empty">{{ ui('No status changes yet') }}</p>
            @else
                <ol class="md-timeline">
                    @foreach ($history as $event)
                        <li>
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <div>
                                <b>{{ ui(ucfirst(str_replace('-', ' ', $event['status'] ?? ''))) }}</b>
                                <small>{{ ! empty($event['at']) ? system_datetime($event['at']) : '' }}</small>
                                <span>{{ $event['reviewer'] ?? ui('Central administration') }}</span>
                                @if (! empty($event['remarks']))
                                    <span>{{ $event['remarks'] }}</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    @endif
</aside>
