<?php

namespace App\Helpers;

use App\Models\Designation;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\Profession;

class MemberRegistrationOptions
{
    /** @return array<string, mixed> */
    public static function all(): array
    {
        return [
            'organizations' => Organization::withoutGlobalScope('user-access')->where('status', 'active')->orderBy('name_bn')->get(['id', 'name_bn', 'name_en']),
            'membershipTypes' => app(MembershipTypes::class)->all(),
            'professions' => Profession::query()->orderBy('name_bn')->get(),
            'designations' => Designation::query()->orderBy('name_bn')->get(),
            'geographicAreas' => GeographicArea::withoutGlobalScope('user-access')->where('status', 'active')->orderBy('sort_order')->orderBy('name_bn')->get(['id', 'name_bn', 'name_en', 'type', 'parent_id'])->groupBy('type'),
        ];
    }
}
