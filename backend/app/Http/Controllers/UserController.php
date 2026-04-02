<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::select(['id', 'name', 'email', 'created_at'])
            ->with([
                'roles' => function($q) {
                    $q->select(['id', 'name']);
                },
                'campaigns' => function($q) {
                    $q->select(['campaigns.id', 'campaigns.name']);
                }
            ])
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|exists:roles,name'
        ]);
        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        
        $user->assignRole($validated['role']);
        
        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $user->load('roles')
        ], 201);
    }
    
    public function show(User $user)
    {
        return response()->json([
            'success' => true,
            'data' => $user->load(['roles', 'campaigns'])
        ]);
    }
    
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'role' => 'sometimes|exists:roles,name'
        ]);
        
        if (isset($validated['name']) || isset($validated['email'])) {
            $user->update($validated);
        }
        
        if (isset($validated['role'])) {
            $user->syncRoles([$validated['role']]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'data' => $user->load('roles')
        ]);
    }
    
    public function destroy(User $user)
    {
        $user->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }
}
