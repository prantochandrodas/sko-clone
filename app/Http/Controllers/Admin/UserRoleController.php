<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UserAccess;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignUserRolesRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index(Request $request): View
    {
        abort_if(UserAccess::restricted($request->user()), 403);
        $search = $request->validate(['search' => ['nullable', 'string', 'max:100']])['search'] ?? '';

        return view('admin.user-roles.index', [
            'users' => User::query()->with('roles')
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')->orWhere('email', 'like', '%'.$search.'%');
                }))->orderBy('name')->paginate(pagination_per_page())->withQueryString(),
            'roles' => Role::query()->where('guard_name', 'web')->orderBy('name')->get(),
            'search' => $search,
        ]);
    }

    public function update(AssignUserRolesRequest $request, User $user): RedirectResponse
    {
        abort_if(UserAccess::restricted($request->user()), 403);
        if ($request->user()->is($user) && ! $request->user()->hasRole('superadmin')) {
            throw ValidationException::withMessages(['roles' => 'নিজের ভূমিকা এই পেজ থেকে পরিবর্তন করা যাবে না।']);
        }

        $roles = $request->validated('roles', []);

        if (($user->hasRole('superadmin') || in_array('superadmin', $roles, true)) && ! $request->user()->hasRole('superadmin')) {
            abort(403, 'Only a system administrator can change administrator assignments.');
        }

        if (! $request->user()->hasRole('superadmin')) {
            $granted = Role::query()->whereIn('name', $roles)->where('guard_name', 'web')->with('permissions')->get()->flatMap->permissions->pluck('name');
            abort_if($granted->diff($request->user()->getAllPermissions()->pluck('name'))->isNotEmpty(), 403);
        }
        $user->syncRoles($roles);
        if ($user->hasRole('superadmin')) {
            $user->update(['access_scope' => 'all']);
            $user->assignedOrganizations()->detach();
            $user->assignedAreas()->detach();
            $user->assignedUnits()->detach();
        }

        return to_route('admin.user-roles.index')->with('status', 'ব্যবহারকারীর ভূমিকা হালনাগাদ হয়েছে।');
    }
}
