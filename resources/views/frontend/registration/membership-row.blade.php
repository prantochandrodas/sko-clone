<div class="row g-3 align-items-end border rounded p-2 mb-3" data-membership-row>
    @include('frontend.registration.field', ['field' => ['name' => "memberships[$index][organization_id]", 'old' => "memberships.$index.organization_id", 'label' => 'সংগঠন', 'type' => 'select', 'options' => $organizations->mapWithKeys(fn ($organization) => [$organization->id => $organization->displayName()]), 'column' => 'col-md-6']])
    @include('frontend.registration.field', ['field' => ['name' => "memberships[$index][member_type]", 'old' => "memberships.$index.member_type", 'label' => 'সদস্যপদের ধরন', 'type' => 'select', 'options' => $membershipTypes->mapWithKeys(fn ($membershipType) => [$membershipType->code => $membershipType->displayName()]), 'column' => 'col-md-5']])
    <div class="col-md-1"><button type="button" class="btn btn-outline-danger" data-remove-membership aria-label="{{ ui('মুছুন') }}"><i class="fa-solid fa-trash"></i></button></div>
</div>
