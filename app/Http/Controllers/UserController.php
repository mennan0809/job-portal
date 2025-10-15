<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        return User::all();
    }

    public function store(Request $request) {
        $request->validate([
            'name'=>'required|string',
            'email'=>'required|email|unique:users',
            'password'=>'required|string|min:6',
            'role'=>'required|string|in:Admin,Job Seeker,Recruiter',
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>$request->role,
            'status'=>'Active',
            'resume'=>$request->resume ?? null,
            'years_of_experience'=>$request->years_of_experience ?? null,
            'company_name'=>$request->company_name ?? null
        ]);

        return response()->json($user, 201);
    }

    public function show($id) {
        return User::findOrFail($id);
    }

    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $user->update($request->all());
        return response()->json($user);
    }

    public function destroy($id) {
        User::destroy($id);
        return response()->json(['message'=>'User deleted']);
    }

    public function ban($id) {
        $user = User::findOrFail($id);
        $user->status = 'Banned';
        $user->save();
        return response()->json(['message'=>"$user->name has been banned"]);
    }

    public function unban($id) {
        $user = User::findOrFail($id);
        $user->status = 'Active';
        $user->save();
        return response()->json(['message'=>"$user->name has been unbanned"]);
    }
}
