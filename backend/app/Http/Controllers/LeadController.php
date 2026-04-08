<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::with(['campaign', 'assignedTo', 'createdBy']);

        // Visibility Scoping
        if (!auth()->user()->hasAnyPermission(['manage-users', 'assign-leads'])) {
            $query->where('assigned_to', auth()->id());
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        // Filter by Status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by Assigned User
        if ($request->has('assigned_to') && $request->assigned_to) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Filter by Campaign
        if ($request->has('campaign_id') && $request->campaign_id) {
            $query->where('campaign_id', $request->campaign_id);
        }

        // Filter by Date (single or range)
        if ($request->has('date') && $request->date) {
            $date = $request->date;
            if ($date === 'today') {
                $query->whereDate('created_at', now()->toDateString());
            } else {
                $query->whereDate('created_at', $date);
            }
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Sorting
        $sortField = $request->input('sort_by', 'created_at');
        $sortDirection = $request->input('sort_order', 'desc');
        
        if (in_array($sortField, ['name', 'email', 'company', 'status', 'created_at'])) {
            $query->orderBy($sortField, $sortDirection);
        }

        if ($request->has('export') && $request->export === 'true') {
            $leads = $query->get();
            $filename = "leads_export_" . date('Y-m-d_H-i-s') . ".xls";

            // Extract all unique custom_fields keys
            $customKeys = [];
            foreach ($leads as $lead) {
                if (is_array($lead->custom_fields)) {
                    foreach (array_keys($lead->custom_fields) as $key) {
                        $customKeys[$key] = ucwords(str_replace('_', ' ', $key));
                    }
                }
            }

            $headers = [
                "Content-type"        => "application/vnd.ms-excel",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            return response()->stream(function() use($leads, $customKeys) {
                echo "<table border='1'>";
                echo "<tr>";
                echo "<th>Lead Code</th>";
                echo "<th>Name</th>";
                echo "<th>Email</th>";
                echo "<th>Phone</th>";
                echo "<th>Company</th>";
                echo "<th>Campaign</th>";
                echo "<th>Assigned To</th>";
                echo "<th>Status</th>";
                echo "<th>Notes</th>";
                echo "<th>Created At</th>";
                
                foreach ($customKeys as $label) {
                    echo "<th>{$label}</th>";
                }
                echo "</tr>";

                foreach ($leads as $lead) {
                    echo "<tr>";
                    echo "<td>SM-{$lead->id}</td>";
                    echo "<td>{$lead->name}</td>";
                    echo "<td>{$lead->email}</td>";
                    echo "<td>{$lead->phone}</td>";
                    echo "<td>{$lead->company}</td>";
                    echo "<td>" . ($lead->campaign ? $lead->campaign->name : 'None') . "</td>";
                    echo "<td>" . ($lead->assignedTo ? $lead->assignedTo->name : 'Unassigned') . "</td>";
                    echo "<td>{$lead->status}</td>";
                    echo "<td>{$lead->notes}</td>";
                    $createdAt = $lead->created_at ? $lead->created_at->format('Y-m-d H:i:s') : '';
                    echo "<td>{$createdAt}</td>";
                    
                    $cf = is_array($lead->custom_fields) ? $lead->custom_fields : [];
                    foreach (array_keys($customKeys) as $key) {
                        $val = isset($cf[$key]) ? htmlspecialchars((string)$cf[$key]) : '';
                        echo "<td>{$val}</td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
            }, 200, $headers);
        }

        $leads = $query->paginate(10);
        
        return response()->json([
            'success' => true,
            'data' => $leads
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'company' => 'nullable|string',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
            'campaign_id' => 'nullable|exists:campaigns,id',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        
        $validated['created_by'] = auth()->id();
        
        // Auto-assign to creator if not specified
        if (!isset($validated['assigned_to']) || empty($validated['assigned_to'])) {
            $validated['assigned_to'] = auth()->id();
        }
        
        $lead = Lead::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Lead created successfully',
            'data' => $lead->load(['campaign', 'assignedTo'])
        ], 201);
    }
    
    public function show(Lead $lead)
    {
        if (!auth()->user()->hasAnyPermission(['manage-users', 'assign-leads']) && $lead->assigned_to !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $lead->load(['campaign', 'assignedTo', 'createdBy'])
        ]);
    }
    
    public function update(Request $request, Lead $lead)
    {
        if (!auth()->user()->hasAnyPermission(['manage-users', 'assign-leads', 'edit-leads']) && $lead->assigned_to !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email',
            'phone' => 'nullable|string',
            'company' => 'nullable|string',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
            'campaign_id' => 'nullable|exists:campaigns,id',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        
        $lead->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Lead updated successfully',
            'data' => $lead->load(['campaign', 'assignedTo'])
        ]);
    }
    
    public function destroy(Lead $lead)
    {
        if (!auth()->user()->hasAnyPermission(['manage-users', 'assign-leads']) && $lead->assigned_to !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $lead->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Lead deleted successfully'
        ]);
    }
    
    public function assign(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);
        
        $lead->update(['assigned_to' => $validated['user_id']]);
        
        return response()->json([
            'success' => true,
            'message' => 'Lead assigned successfully',
            'data' => $lead->load('assignedTo')
        ]);
    }
}
