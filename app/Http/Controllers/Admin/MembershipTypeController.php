<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveMembershipTypeRequest;
use App\Models\Member;
use App\Models\MembershipType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MembershipTypeController extends Controller
{
    private const DEFAULT_ICON = 'fa-solid fa-circle-check';

    public function index(Request $request): View
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);
        $search = $data['search'] ?? '';
        $status = $data['status'] ?? '';

        $membershipTypes = MembershipType::query()
            ->when($search !== '', fn($query) => $query->where(fn($query) => $query->where('name_bn', 'like', '%' . $search . '%')->orWhere('name_en', 'like', '%' . $search . '%')->orWhere('code', 'like', '%' . $search . '%')))
            ->when($status === 'active', fn($query) => $query->where('is_active', 1))
            ->when($status === 'inactive', fn($query) => $query->where('is_active', 0))
            ->orderBy('sort_order')->orderBy('id')
            ->paginate(pagination_per_page())->withQueryString();

        return view('admin.membership-types.index', compact('membershipTypes', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.membership-types.form', [
            'membershipType' => new MembershipType(['icon' => self::DEFAULT_ICON, 'sort_order' => 0, 'is_active' => true]),
            'colorClasses' => MembershipType::COLOR_CLASSES,
        ]);
    }

    public function store(SaveMembershipTypeRequest $request): RedirectResponse
    {
        MembershipType::create($this->payload($request));

        return $this->saved($request);
    }

    public function edit(MembershipType $membershipType): View
    {
        return view('admin.membership-types.form', [
            'membershipType' => $membershipType,
            'colorClasses' => MembershipType::COLOR_CLASSES,
        ]);
    }

    public function update(SaveMembershipTypeRequest $request, MembershipType $membershipType): RedirectResponse
    {
        $membershipType->update($this->payload($request));

        return $this->saved($request);
    }

    public function destroy(MembershipType $membershipType): RedirectResponse
    {
        if (Member::withoutGlobalScope('user-access')->where('member_type', $membershipType->code)->exists() || DB::table('member_organization')->where('member_type', $membershipType->code)->exists()) {
            return back()->withErrors(['member' => ui('This record is used by registered members and cannot be deleted')]);
        }
        $membershipType->delete();

        return back()->with('success', ui('Record deleted'));
    }

    private function payload(SaveMembershipTypeRequest $request): array
    {
        $data = $request->validated();

        $icon = $data['icon'] ?? null ?: self::DEFAULT_ICON;
        if (preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches)) {
            $icon = 'fa-' . $matches[1] . ' ' . $matches[2];
        }
        $data['icon'] = $icon;

        return $data;
    }

    private function saved(Request $request): RedirectResponse
    {
        return ($request->user()->can('membership-types.view') ? redirect()->route('admin.membership-types.index') : back())->with('success', ui('Changes saved successfully'));
    }
}
