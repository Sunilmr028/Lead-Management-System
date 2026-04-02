<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

        $campaignLeadsQuery = Campaign::query()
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
            'active_campaigns_count' => Campaign::where('status', 'active')->count(),
            'inactive_campaigns_count' => Campaign::whereIn('status', ['inactive', 'paused'])->count(),
            'total_users' => User::count(),
            'online_users' => Schema::hasTable('personal_access_tokens') 
                ? DB::table('personal_access_tokens')
                    ->where('last_used_at', '>=', now()->subMinutes(15))
                    ->distinct('tokenable_id')
                    ->count('tokenable_id')
                : 0,
            'recent_leads' => $recentLeadsQuery
                ->select(['id', 'name', 'email', 'status', 'campaign_id', 'assigned_to', 'created_at'])
                ->latest()
                ->take(5)
                ->get(),
            'active_campaigns' => Campaign::where('status', 'active')
                ->select(['id', 'name', 'status', 'description'])
                ->with(['users' => function($q) {
                    $q->select(['users.id', 'users.name', 'users.email']);
                }])
                ->get(),
            'campaign_leads' => $campaignLeadsQuery->get(),
        ];
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
