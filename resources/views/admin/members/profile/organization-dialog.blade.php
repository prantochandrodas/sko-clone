{{-- The popup that opens when "Add organization" is clicked. Needs: $member, $availableOrganizations, $membershipTypes --}}
<dialog class="md-payment-dialog" id="organization-dialog">
    <form method="POST" action="{{ route('admin.member.organizations.store', $member->id) }}">
        @csrf
        <h3>{{ ui('Add organization membership') }}</h3>

        <label class="md-field">{{ ui('Organization') }}
            <select name="organization_id" required>
                <option value="">{{ ui('Select') }}</option>
                @foreach ($availableOrganizations as $organization)
                    <option value="{{ $organization->id }}" @selected((int) old('organization_id') === $organization->id)>{{ $organization->displayName() }}</option>
                @endforeach
            </select>
        </label>

        <label class="md-field">{{ ui('Membership type') }}
            <select name="member_type" required>
                <option value="">{{ ui('Select') }}</option>
                @foreach ($membershipTypes as $type)
                    <option value="{{ $type->code }}" @selected(old('member_type') === $type->code)>{{ $type->displayName() }}</option>
                @endforeach
            </select>
        </label>

        <div class="md-actions">
            <button type="button" class="md-button" data-payment-close>{{ ui('Cancel') }}</button>
            <button class="md-button md-primary">{{ ui('Save') }}</button>
        </div>
    </form>
</dialog>
