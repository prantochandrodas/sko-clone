<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CommitteeAreas;
use App\Helpers\UploadHelper;
use App\Helpers\UserAccess;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilterUserUnitsRequest;
use App\Http\Requests\Admin\SaveUserRequest;
use App\Models\Committee;
use App\Models\CommitteeLevel;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['per_page' => ['nullable', 'integer', 'in:10,25,50,100'], 'search' => ['nullable', 'string', 'max:100'], 'role' => ['nullable', 'string', 'max:100'], 'organization_id' => ['nullable', 'integer'], 'status' => ['nullable', 'in:active,pending,inactive,suspended']]);
        $query = User::query()->with(['roles', 'assignedOrganizations', 'assignedAreas', 'assignedUnits'])
            ->when(UserAccess::restricted($request->user()), fn ($query) => $query->whereKey($request->user()->id))
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('name_bn', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('username', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%")->orWhere('user_code', 'like', "%{$search}%")))
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->whereHas('roles', fn ($query) => $query->where('name', $role)))
            ->when($filters['organization_id'] ?? null, fn ($query, $id) => $query->whereHas('assignedOrganizations', fn ($query) => $query->whereKey($id)))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status));
        $counts = (clone $query)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.users.index', [
            'users' => $query->orderBy('id')->paginate(pagination_per_page())->withQueryString(), 'counts' => $counts,
            'roles' => Role::query()->where('guard_name', 'web')->orderBy('name')->get(),
            'organizations' => Organization::query()->orderBy('name_en')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        abort_if(UserAccess::restricted($request->user()), 403);

        return view('admin.users.create', $this->formData($request, new User(['status' => 'active', 'access_scope' => 'selected', 'change_password' => true])));
    }

    public function edit(Request $request, User $user): View
    {
        abort_if(UserAccess::restricted($request->user()) || ($user->hasRole('superadmin') && ! $request->user()->hasRole('superadmin')), 403);

        return view('admin.users.edit', $this->formData($request, $user));
    }

    private function formData(Request $request, User $user): array
    {
        $actor = $request->user();
        $roles = Role::query()->where('guard_name', 'web')->with('permissions')->orderBy('name')->get();
        if (! $actor->hasRole('superadmin')) {
            $roles = $roles->filter(fn (Role $role): bool => $role->name !== 'superadmin' && $role->permissions->pluck('name')->diff($actor->getAllPermissions()->pluck('name'))->isEmpty());
        }

        $user->load(['roles', 'assignedOrganizations', 'assignedCommittees']);
        if (! $user->exists) {
            $default = system_setting('default_organization');
            $user->setRelation('assignedOrganizations', Organization::query()->where(fn ($query) => $query->where('code', $default)->orWhere('acronym', $default)->orWhere('name_en', $default)->orWhere('name_bn', $default))->get());
        }

        $organizations = Organization::query()->orderBy('name_en')->get();
        $organizationIds = $this->selectedIds('organization_ids', $user->assignedOrganizations->modelKeys());
        $committeeIds = $this->selectedIds('committee_ids', $user->assignedCommittees->modelKeys());
        $accessGroups = [
            'organizations' => ['label' => 'Organizations', 'field' => 'organization_ids', 'items' => $organizations, 'selected' => $organizationIds],
        ];
        $committees = Committee::query()->with('organization')->ordered()->get()->groupBy('committee_level_id');
        $areas = new CommitteeAreas;
        $committeeAreas = $committees->flatten()->mapWithKeys(fn (Committee $committee): array => [$committee->id => $areas->chain($committee)])->all();
        foreach (CommitteeLevel::query()->with('heads')->ordered()->get() as $level) {
            $items = $committees->get($level->id, collect());
            $accessGroups['level_'.$level->id] = ['label' => $level->localizedName(), 'field' => 'committee_ids', 'items' => $items, 'selected' => array_values(array_intersect($committeeIds, $items->pluck('id')->all())),
                'level' => $level->id, 'top' => $level->heads->isEmpty(), 'subordinates' => array_values(array_diff($level->selfAndSubordinateIds(), [$level->id]))];
        }

        return [
            'user' => $user,
            'roles' => $roles,
            'accessGroups' => $accessGroups,
            'committeeAreas' => $committeeAreas,
            'canAssign' => $actor->can('users.assign-roles') && (! $actor->is($user) || $actor->hasRole('superadmin')),
        ];
    }

    /** @param list<int> $fallback
     * @return list<int>
     */
    private function selectedIds(string $field, array $fallback): array
    {
        $values = old($field, $fallback);

        return is_array($values) ? array_values(array_map('intval', array_filter($values, fn ($value): bool => is_scalar($value) && is_numeric($value)))) : [];
    }

    /** @param list<int> $organizations
     * @param  list<int>  $areas
     * @param  list<int>  $selected
     * @return Collection<int, OrganizationUnit>
     */
    private function unitOptions(array $organizations, array $areas, array $selected = []): Collection
    {
        $matchingAreas = [];
        if ($organizations !== [] && $areas !== []) {
            $parents = GeographicArea::query()->pluck('parent_id', 'id')->all();
            $within = static function (int $identifier, int $ancestor) use ($parents): bool {
                $visited = [];
                while ($identifier && ! isset($visited[$identifier])) {
                    if ($identifier === $ancestor) {
                        return true;
                    }
                    $visited[$identifier] = true;
                    $identifier = (int) ($parents[$identifier] ?? 0);
                }

                return false;
            };
            $roots = array_filter($areas, fn ($identifier): bool => ! collect($areas)->contains(fn ($other): bool => $other !== $identifier && $within($other, $identifier)));
            foreach (array_keys($parents) as $identifier) {
                if (collect($roots)->contains(fn ($root): bool => $within((int) $identifier, $root))) {
                    $matchingAreas[] = (int) $identifier;
                }
            }
        }

        return OrganizationUnit::query()->with('organization')->where(function ($query) use ($organizations, $matchingAreas, $selected): void {
            $query->where(fn ($query) => $query->whereIn('organization_id', $organizations)->whereIn('geographic_area_id', $matchingAreas));
            if ($selected !== []) {
                $query->orWhereIn('id', $selected);
            }
        })->orderBy('organization_id')->orderBy('sort_order')->orderBy('id')->get();
    }

    public function unitOptionsView(FilterUserUnitsRequest $request): View
    {
        $areas = [];
        foreach (UserAccess::GEOGRAPHY_FIELDS as $field => $type) {
            $areas = array_merge($areas, array_map('intval', $request->validated($field, [])));
        }
        $organizations = array_map('intval', $request->validated('organization_ids', []));

        return view('admin.users.options', [
            'group' => 'units', 'field' => 'unit_ids',
            'items' => $this->unitOptions($organizations, $areas),
            'selectedIds' => array_map('intval', $request->validated('unit_ids', [])),
            'emptyMessage' => $organizations === [] || $areas === [] ? 'Select organizations and areas first' : 'No records found',
        ]);
    }

    public function store(SaveUserRequest $request): RedirectResponse
    {
        return $this->save($request, new User);
    }

    public function update(SaveUserRequest $request, User $user): RedirectResponse
    {
        return $this->save($request, $user);
    }

    private function save(SaveUserRequest $request, User $user): RedirectResponse
    {
        $oldPhoto = $user->photo_path;
        $newPhoto = $request->hasFile('photo') ? UploadHelper::upload($request->file('photo'), 'users/photos') : null;
        try {
            DB::transaction(function () use ($request, $user, $newPhoto): void {
                $data = $request->safe()->except(['photo', 'remove_photo', 'roles', 'permissions', 'organization_ids', 'division_ids', 'district_ids', 'upazila_ids', 'metropolitan_ids', 'unit_ids', 'committee_ids', 'access_scope', 'selection_modes']);
                if (empty($data['password'])) {
                    unset($data['password']);
                }
                $data['change_password'] = $request->boolean('change_password');
                if ($newPhoto || $request->boolean('remove_photo')) {
                    $data['photo_path'] = $newPhoto;
                }
                if (! $user->exists) {
                    $data['user_code'] = 'SKO-'.Str::upper((string) Str::ulid());
                    $data['access_scope'] = 'selected';
                }
                $user->fill($data)->save();
                if ($request->user()->can('users.assign-roles') && (! $request->user()->is($user) || $request->user()->hasRole('superadmin'))) {
                    $user->syncRoles($request->validated('roles', []));
                    $all = $user->hasRole('superadmin') || $request->validated('access_scope') === 'all';
                    $user->assignedOrganizations()->sync($all ? [] : $request->validated('organization_ids', []));
                    $areaIds = [];
                    foreach (UserAccess::GEOGRAPHY_FIELDS as $field => $type) {
                        $areaIds = array_merge($areaIds, $request->validated($field, []));
                    }
                    // The form no longer sends geography or units, so keep what is already stored
                    if ($all || $request->hasAny(array_keys(UserAccess::GEOGRAPHY_FIELDS))) {
                        $user->assignedAreas()->sync($all ? [] : $areaIds);
                    }
                    if ($all || $request->has('unit_ids')) {
                        $user->assignedUnits()->sync($all ? [] : $request->validated('unit_ids', []));
                    }
                    $user->assignedCommittees()->sync($all ? [] : $request->validated('committee_ids', []));
                    $user->access_scope = $all ? 'all' : 'selected';
                    $user->organization = Str::limit($all ? 'All organizations' : $user->assignedOrganizations()->pluck('acronym')->join(', '), 145, '');
                    $user->unit_name = Str::limit($all ? 'All units' : $user->assignedUnits()->pluck('name_en')->join(', '), 145, '');
                    $user->save();
                }
            });
        } catch (\Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('uploads')->delete(substr($newPhoto, 8));
            }
            throw $exception;
        }
        if (($newPhoto || $request->boolean('remove_photo')) && $oldPhoto) {
            Storage::disk('uploads')->delete(substr($oldPhoto, 8));
        }
        $route = $request->user()->can('users.view') ? 'admin.users.index' : ($request->user()->can('users.edit') ? 'admin.users.edit' : 'admin.users.create');

        return to_route($route, $route === 'admin.users.edit' ? $user : [])->with('success', ui('User saved successfully'));
    }
}
