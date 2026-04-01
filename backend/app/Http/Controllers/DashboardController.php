<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isAdmin = $user->hasAnyPermission(['manage-users', 'assign-leads']);

        $leadsQuery = Lead::query();
        $recentLeadsQuery = Lead::with(['campaign', 'assignedTo']);

        if (!$isAdmin) {
            $leadsQuery->where('assigned_to', $user->id);
            $recentLeadsQuery->where('assigned_to', $user->id);
        }

        $campaignLeadsQuery = Campaign::where('status', 'active')
            ->withCount(['leads' => function($q) use ($user, $isAdmin) {
                if (!$isAdmin) {
                    $q->where('assigned_to', $user->id);
                }
            }]);

        if (!$isAdmin) {
            $campaignLeadsQuery->whereHas('users', function($q) use ($user) {
                $q->where('users.id', $user->id);
            });
        }

        $data = [
            'total_leads' => $leadsQuery->count(),
            'total_campaigns' => Campaign::count(),
            'total_users' => User::count(),
            'recent_leads' => $recentLeadsQuery
                ->latest()
                ->take(5)
                ->get(),
            'active_campaigns' => Campaign::where('status', 'active')
                ->with('users')
                ->get(),
            'campaign_leads' => $campaignLeadsQuery->get(),
        ];
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
