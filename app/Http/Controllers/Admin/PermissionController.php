<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePermissionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:100']])['search'] ?? '';

        return view('admin.permissions.index', [
            'permissions' => Permission::query()->where('guard_name', 'web')
                ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('name_bn', 'like', '%'.$search.'%')
                        ->orWhere('group_name', 'like', '%'.$search.'%')
                        ->orWhere('details_bn', 'like', '%'.$search.'%');
                }))
                ->withCount('roles')->orderBy('name')->paginate(pagination_per_page())->withQueryString(),
            'editingPermission' => null,
            'search' => $search,
        ]);
    }

    public function edit(Permission $permission): View
    {
        abort_unless($permission->guard_name === 'web', 404);
        abort_if((bool) $permission->is_system, 403, 'System permissions are protected.');

        return view('admin.permissions.index', [
            'permissions' => Permission::query()->where('guard_name', 'web')->withCount('roles')->orderBy('name')->paginate(pagination_per_page()),
            'editingPermission' => $permission,
            'search' => '',
        ]);
    }

    public function update(SavePermissionRequest $request, Permission $permission): RedirectResponse
    {
        abort_unless($permission->guard_name === 'web', 404);
        abort_if((bool) $permission->is_system, 403, 'System permissions are protected.');
        $permission->update($request->safe()->only(['name', 'group_name', 'name_bn', 'details_bn']));

        return to_route('admin.permissions.index')->with('status', 'অনুমতি হালনাগাদ হয়েছে।');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        abort_unless($permission->guard_name === 'web', 404);

        if ((bool) $permission->is_system || $permission->roles()->exists() || $permission->users()->exists()) {
            throw ValidationException::withMessages(['permission' => 'ব্যবহৃত অথবা সিস্টেম অনুমতি মুছে ফেলা যাবে না।']);
        }

        $permission->delete();

        return to_route('admin.permissions.index')->with('status', 'অনুমতি মুছে ফেলা হয়েছে।');
    }
}
