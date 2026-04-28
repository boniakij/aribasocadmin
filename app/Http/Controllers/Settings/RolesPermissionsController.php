<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class RolesPermissionsController extends Controller
{
    public function index()
    {
        $roles = Role::with(['permissions'])->withCount('users')->get();
        return view('settings.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all()->groupBy(function ($item) {
            // Simple grouping by first word for UI organization (optional but nice)
            return explode(' ', $item->name)[1] ?? 'General';
        });
        // Or just flat list if grouping is too complex for now, but let's try a simple flat list for robustness first, 
        // actually flat list is safer, let user handle grouping in view if needed.
        $permissions = Permission::all();

        return view('settings.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name|max:255',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id' // Validate permission IDs
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('settings.roles')->with('status', 'Role created successfully.');
    }
}
