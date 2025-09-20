<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Home;

class AdminController extends Controller
{
    public function index()
    {
        /** @var User $user */ // This helps your IDE understand the type
        $user = Auth::user(); // Using facade instead of auth() helper 
        
        if ($user->hasAnyRole(['admin'])) {
            return view('admin.dashboard', [
                'user' => $user,
                'isAdmin' => $user->hasRole('admin')
            ]);
        }
        if ($user->hasAnyRole(['manager'])) {
            return view('admin.dashboard', [
                'user' => $user,
                'isManager' => $user->hasRole('manager')
            ]);
        }
        
        if ($user->hasAnyRole(['customer'])) {
            $homes = Home::all();
            $users = User::all();
            return view('index',compact('homes','users'));
        }
        
        
        abort(403, 'Unauthorized access - No valid role assigned');
    }
}
