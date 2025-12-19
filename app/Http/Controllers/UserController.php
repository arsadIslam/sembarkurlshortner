<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function users(){
        $logedUser = auth()->user();
        if($logedUser->role==='superadmin'){
            $users = User::where('role','!=','superadmin')
            ->withCount('createdUsers')->get();
        }
        else{
            $users= $logedUser->createdUsers()->withCount('createdUsers')->get();
        }

        return view('users.users', compact('users'));
    }
    public function create()
    {
        return view('users.create');
    }
    public function store(Request $request)
    {
        $userRole = Auth::user();
        // dd($userRole->all());
        $rule = [
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required'
        ];
        if ($userRole->role === 'admin') {
            $rule['role'] = 'required|in:admin,member';
            
        }
        if ($userRole->role === 'superadmin') {
            $rule['companyname'] = 'required|string';
        }
        $request->validate($rule);
        if ($userRole->role === 'superadmin') {
            $role = 'admin';
            $companyname = $request->companyname;
        } else {
            $role = $request->role;
            $companyname = $userRole->companyname;
        }
        // dd( $role);
        $store = User::create([
            'name' => $request->name,
            'created_by'=>$userRole->id,
            'companyname' => $companyname,
            'email' => $request->email,
            'role' => $role,
            'password' => bcrypt($request->password)
        ]);
        return redirect()->route('createview')->with('success', 'New user created successfuly');

    }
}
