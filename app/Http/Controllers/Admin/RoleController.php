<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(){
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function create(){
        return view('admin.roles.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|unique:roles,name|max:255',
        ]);
        
        Role::create(['name' => $request->name]);
        
        return redirect()->route('admin.roles.index')->with('success', 'Role added successfully!');
    }

    public function edit($id){
        $role = Role::findOrFail($id);
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required|unique:roles,name,' . $id . '|max:255',
        ]);
        
        $role = Role::findOrFail($id);
        $role->name = $request->name;
        $role->save();
        
        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully!');
    }

    public function destroy($id){
        $role = Role::findOrFail($id);
        
        // Check if role is being used before deleting
        if ($role->users()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete role. It is assigned to users.');
        }
        
        $role->delete();
        
        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully!');
    }

    public function permissions($id){
        $permissions = Permission::all();
        $role = Role::findOrFail($id);
        $rolePermissions = DB::table("role_has_permissions")
            ->where("role_id", $id)
            ->pluck('permission_id')
            ->all();

        return view('admin.roles.permissions', compact('permissions', 'role', 'rolePermissions'));
    }

    public function syncPermissions(Request $request, $id){
        $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);
        
        $role = Role::findOrFail($id);
        $role->syncPermissions($request->permissions ?? []);
        
        return redirect()->route('admin.roles.permissions', $id)->with('success', 'Permissions updated successfully!');
    }
}