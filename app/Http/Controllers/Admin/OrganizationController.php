<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveOrganizationRequest;
use App\Http\Requests\Admin\UpdateOrganizationStatusRequest;
use App\Models\Member;
use App\Models\Organization;
use App\Models\OrganizationType;
use App\Services\CommitteeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100'], 'status' => ['nullable', Rule::in(Organization::STATUSES)], 'type' => ['nullable', 'string', Rule::exists('organization_types', 'code')], 'selected' => ['nullable', 'integer', 'exists:organizations,id']]);

        $organizations = Organization::query()->with('organizationType')->withCount('units')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query->where('name_bn', 'like', "%{$search}%")->orWhere('name_en', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")->orWhere('acronym', 'like', "%{$search}%")))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->orderBy('id')->paginate(pagination_per_page())->withQueryString();
        $activation = $request->routeIs('admin.organizations.activation');
        $selected = $activation ? (isset($filters['selected']) ? Organization::findOrFail($filters['selected']) : $organizations->first()) : null;

        return view('admin.organizations.index', [
            'organizations' => $organizations,
            'statuses' => Organization::STATUSES,
            'organizationTypes' => OrganizationType::query()->orderBy('name_en')->get(),
            'counts' => Organization::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'activation' => $activation, 'selected' => $selected]);
    }

    public function create(): View
    {
        return view('admin.organizations.form', ['organization' => new Organization, 'organizationTypes' => OrganizationType::query()->orderBy('name_en')->get()]);
    }

    public function edit(Organization $organization): View
    {
        return view('admin.organizations.form', ['organization' => $organization, 'organizationTypes' => OrganizationType::query()->orderBy('name_en')->get()]);
    }

    public function show(Organization $organization): View
    {
        return view('admin.organizations.show', ['organization' => $organization->load('organizationType')->loadCount('units')]);
    }

    public function store(SaveOrganizationRequest $request): RedirectResponse
    {
        return $this->save($request, new Organization);
    }

    public function update(SaveOrganizationRequest $request, Organization $organization): RedirectResponse
    {
        return $this->save($request, $organization);
    }

    private function save(SaveOrganizationRequest $request, Organization $organization): RedirectResponse
    {
        $data = $request->safe()->except(['logo', 'remove_logo']);
        $data['show_on_website'] = $request->boolean('show_on_website');
        $data['settings'] = array_replace(array_fill_keys(Organization::SETTING_KEYS, false), $data['settings'] ?? []);
        if (! $organization->exists) {
            $data['status'] = 'pending';
        }
        $previousLogoPath = $organization->logo_path;
        $uploadedLogoPath = null;
        if ($request->boolean('remove_logo')) {
            $data['logo_path'] = null;
        }
        try {
            if ($request->hasFile('logo')) {
                $uploadedLogoPath = UploadHelper::upload($request->file('logo'), 'organizations/logos');
                $data['logo_path'] = $uploadedLogoPath;
            }
            $organization->fill($data)->save();
        } catch (\Throwable $exception) {
            if ($uploadedLogoPath) {
                Storage::disk('uploads')->delete(substr($uploadedLogoPath, 8));
            }

            throw $exception;
        }
        if (($uploadedLogoPath || $request->boolean('remove_logo')) && $previousLogoPath) {
            Storage::disk('uploads')->delete(substr($previousLogoPath, 8));
        }

        $destination = $request->user()->can('organizations.view')
            ? redirect()->route('admin.organizations.show', $organization)
            : ($request->user()->can('organizations.edit') ? redirect()->route('admin.organizations.edit', $organization) : redirect()->route('admin.organizations.create'));

        return $destination->with('success', ui('Changes saved successfully'));
    }

    public function status(UpdateOrganizationStatusRequest $request, Organization $organization): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($data, $request, $organization): void {
            $record = Organization::query()->lockForUpdate()->findOrFail($organization->id);
            if ($record->status === $data['status']) {
                return;
            }
            $history = $record->status_history ?? [];
            $history[] = ['from' => $record->status, 'to' => $data['status'], 'reason' => $data['reason'] ?? '', 'by' => $request->user()->name, 'user_id' => $request->user()->getKey(), 'at' => now()->toIso8601String()];
            $record->update(['status' => $data['status'], 'status_history' => $history]);
        });

        return redirect()->route('admin.organizations.activation', ['selected' => $organization->getKey()])->with('success', ui('Status updated successfully'));
    }

    public function generateCommittees(Organization $organization, CommitteeGenerator $generator): RedirectResponse
    {
        $result = $generator->generateForOrganization($organization);

        $message = $result['created'] > 0
            ? sprintf(
                '%s — %s টি কমিটি সফলভাবে তৈরি হয়েছে (অপেক্ষমাণ অবস্থায়)। বিদ্যমান ছিল: %s টি।',
                $organization->displayName(),
                system_number($result['created']),
                system_number($result['skipped']),
            )
            : sprintf(
                '%s — সকল কমিটি (%s টি) ইতিমধ্যেই তৈরি করা আছে।',
                $organization->displayName(),
                system_number($result['skipped']),
            );

        return redirect()->back()->with('success', $message);
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        if (Member::withoutGlobalScope('user-access')->where(fn ($query) => $query->where('organization_id', $organization->id)->orWhereHas('organizations', fn ($organizations) => $organizations->where('organizations.id', $organization->id)))->exists()) {
            return back()->withErrors(['member' => ui('This record is used by registered members and cannot be deleted')]);
        }
        if ($organization->assignedUsers()->exists()) {
            return back()->withErrors(['access' => ui('Remove user access assignments before deleting this record')]);
        }

        if ($organization->units()->exists()) {
            return back()->withErrors(['organization' => ui('Remove linked units before deleting')]);
        }
        $logo = $organization->logo_path;
        $organization->delete();
        if ($logo) {
            Storage::disk('uploads')->delete(substr($logo, 8));
        }

        return redirect()->route('admin.organizations.index')->with('success', ui('Record deleted'));
    }
}
