<?php

namespace App\Helpers;

use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class UserAccess
{
    public const GEOGRAPHY_FIELDS = ['division_ids' => 'division', 'district_ids' => 'district', 'upazila_ids' => 'upazila', 'metropolitan_ids' => 'metropolitan'];

    public const ASSIGNMENT_FIELDS = ['organizations' => 'organization_ids', 'divisions' => 'division_ids', 'districts' => 'district_ids', 'upazilas' => 'upazila_ids', 'metropolitans' => 'metropolitan_ids', 'units' => 'unit_ids', 'committees' => 'committee_ids'];

    public static function restricted(?User $user): bool
    {
        return $user && $user->access_scope === 'selected' && ! $user->hasRole('superadmin');
    }

    /** Committees the user may work with; null means no restriction.
     * @return list<int>|null
     */
    public static function committeeIds(?User $user): ?array
    {
        return self::restricted($user) ? self::assigned($user, 'committee_user', 'committee_id') : null;
    }

    /** @return list<int> */
    public static function assigned(User $user, string $table, string $column): array
    {
        return DB::table($table)->where('user_id', $user->id)->pluck($column)->map(fn ($id): int => (int) $id)->all();
    }

    /** @return array{organizations: list<int>, areas: list<int>, units: list<int>} */
    public static function identifiers(User $user): array
    {
        return [
            'organizations' => self::assigned($user, 'organization_user', 'organization_id'),
            'areas' => self::assigned($user, 'geographic_area_user', 'geographic_area_id'),
            'units' => self::assigned($user, 'organization_unit_user', 'organization_unit_id'),
        ];
    }

    public static function apply(Builder $query, ?User $user): void
    {
        if (! self::restricted($user)) {
            return;
        }
        $ids = self::identifiers($user);
        $model = $query->getModel();
        $identifiers = match (true) {
            $model instanceof Organization => $ids['organizations'],
            $model instanceof GeographicArea => $ids['areas'],
            $model instanceof OrganizationUnit => $ids['units'],
            default => [],
        };
        $query->whereIn($model->qualifyColumn('id'), $identifiers);
    }

    public static function allows(User $user, string $model, int $identifier): bool
    {
        $query = $model::withoutGlobalScope('user-access');
        self::apply($query, $user);

        return $query->whereKey($identifier)->exists();
    }
}
