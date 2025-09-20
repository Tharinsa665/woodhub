<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(){
        $users = User::with('roles')->get();
        $roles = Role::pluck('name','name')->all();
        return view('admin.users.index', compact('users','roles'));
    }

    public function create(){
        $roles = Role::pluck('name','name')->all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'roles' => 'required|array'
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        
        $user->syncRoles($request->roles);

        return redirect()->route('admin.users.index')->with('success', 'User added successfully!');
    }

    public function edit($id){
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::pluck('name','name')->all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::findOrFail($id);
        $user->syncRoles($request->role);

        return redirect()->route('admin.users.index')->with('success', 'User role updated successfully!');
    }

    public function destroy($id){
        $user = User::findOrFail($id);
        
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account!');
        }
        
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully!');
    }
}