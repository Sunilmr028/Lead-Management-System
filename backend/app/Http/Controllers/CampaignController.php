<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isAdmin = $user->hasAnyPermission(['manage-users', 'assign-leads', 'assign-campaigns']);
        
        $query = Campaign::select(['id', 'name', 'status', 'description', 'start_date', 'end_date', 'created_by'])
            ->with([
                'users' => function($q) {
                    $q->select(['users.id', 'users.name', 'users.email']);
                },
                'creator' => function($q) {
                    $q->select(['id', 'name']);
                },
                'leads' => function($q) use ($user, $isAdmin) {
                    $q->select(['leads.id', 'leads.campaign_id', 'leads.assigned_to']);
                    if (!$isAdmin) {
                        $q->where('assigned_to', $user->id);
                    }
                }
            ]);

        if (!$isAdmin) {
            $query->whereHas('users', function($q) use ($user) {
                $q->where('users.id', $user->id);
            });
        }

        $campaigns = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $campaigns
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,paused,completed',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'users' => 'nullable|array',
            'users.*' => 'exists:users,id'
        ]);
        
        $validated['created_by'] = auth()->id();
        
        $campaign = Campaign::create($validated);
        
        if (isset($validated['users'])) {
            $campaign->users()->sync($validated['users']);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Campaign created successfully',
            'data' => $campaign->load('users')
        ], 201);
    }
    
    public function show(Campaign $campaign)
    {
        $user = auth()->user();
        $isAdmin = $user->hasAnyPermission(['manage-users', 'assign-leads', 'assign-campaigns']);
        
        if (!$isAdmin) {
            if (!$campaign->users->contains($user->id)) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        }

        return response()->json([
            'success' => true,
            'data' => $campaign->load(['users', 'creator', 'leads' => function($q) use ($user, $isAdmin) {
                if (!$isAdmin) {
                    $q->where('assigned_to', $user->id);
                }
            }])
        ]);
    }
    
    public function update(Request $request, Campaign $campaign)
    {
        $user = auth()->user();
        if (!$user->hasAnyPermission(['manage-users', 'manage-roles', 'assign-campaigns'])) {
             return response()->json(['success' => false, 'message' => 'Unauthorized to update campaigns'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:active,paused,completed',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'users' => 'nullable|array',
            'users.*' => 'exists:users,id'
        ]);
        
        $campaign->update($validated);
        
        if (isset($validated['users'])) {
            $campaign->users()->sync($validated['users']);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Campaign updated successfully',
            'data' => $campaign->load('users')
        ]);
    }
    
    public function destroy(Campaign $campaign)
    {
        if (!auth()->user()->hasAnyPermission(['manage-users', 'manage-roles'])) {
             return response()->json(['success' => false, 'message' => 'Unauthorized to delete campaigns'], 403);
        }

        $campaign->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Campaign deleted successfully'
        ]);
    }
    
    public function assignUsers(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);
        
        $campaign->users()->sync($validated['user_ids']);
        
        return response()->json([
            'success' => true,
            'message' => 'Users assigned to campaign successfully',
            'data' => $campaign->load('users')
        ]);
    }
}
