<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(){ $this->middleware(['auth:sanctum','role:admin']); }

    public function index(){ return UserResource::collection(\App\Models\User::with('roles')->get()); }

    public function store(StoreUserRequest $r){
        $data = $r->validated();
        $user = \App\Models\User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
        ]);
        if(!empty($data['role'])) $user->assignRole($data['role']);
        return new UserResource($user);
    }

    public function update(UpdateUserRequest $r,$id){
        $user = \App\Models\User::findOrFail($id);
        $data = $r->validated();
        $user->update($data);
        if(isset($data['role'])) {
            $user->syncRoles([$data['role']]);
        }
        return new UserResource($user);
    }

    public function destroy($id){
        $user = \App\Models\User::findOrFail($id);
        $user->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
