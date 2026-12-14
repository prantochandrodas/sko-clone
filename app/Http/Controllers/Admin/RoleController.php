<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveRoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:100']])['search'] ?? '';

        return view('admin.roles.index', [
            'roles' => Role::query()->where('guard_name', 'web')
                ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
                ->with('permissions')->withCount('users')->orderBy('name')->paginate(pagination_per_page())->withQueryString(),

            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.roles.create', [
            'permissions' => Permission::query()->where('guard_name', 'web')->orderBy('group_name')->orderBy('name')->get(),
        ]);
    }

    public function edit(Request $request, Role $role): View
    {
        abort_unless($role->guard_name === 'web', 404);
        abort_if($role->name === 'superadmin' && ! $request->user()->hasRole('superadmin'), 403, 'Only a superadmin can edit this role.');

        return view('admin.roles.edit', [
            'role' => $role->load('permissions')->loadCount('users'),
            'permissions' => Permission::query()->where('guard_name', 'web')->orderBy('group_name')->orderBy('name')->get(),
        ]);
    }

    public function store(SaveRoleRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $role = Role::create(['name' => $request->validated('name'), 'guard_name' => 'web']);
            $role->syncPermissions($request->validated('permissions', []));
        });

        return to_route('admin.roles.index')->with('status', 'ভূমিকা তৈরি হয়েছে।');
    }

    public function update(SaveRoleRequest $request, Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);
        abort_if($role->name === 'superadmin' && ! $request->user()->hasRole('superadmin'), 403, 'Only a superadmin can edit this role.');

        DB::transaction(function () use ($request, $role): void {
            $role->update(['name' => $request->validated('name')]);
            $role->syncPermissions($request->validated('permissions', []));
        });

        return to_route('admin.roles.index')->with('status', 'ভূমিকা হালনাগাদ হয়েছে।');
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);

        if ($role->name === 'superadmin' || $role->users()->exists()) {
            throw ValidationException::withMessages(['role' => 'ব্যবহৃত অথবা সিস্টেম অ্যাডমিন ভূমিকা মুছে ফেলা যাবে না।']);
        }

        $role->delete();

        return to_route('admin.roles.index')->with('status', 'ভূমিকা মুছে ফেলা হয়েছে।');
    }
}
