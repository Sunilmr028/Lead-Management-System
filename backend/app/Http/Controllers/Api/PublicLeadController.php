<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\ApiKey;
use Illuminate\Http\Request;

class PublicLeadController extends Controller
{
    public function store(Request $request)
    {
        // Validate API key
        $apiKeyValue = $request->header('X-API-Key');
        
        if (!$apiKeyValue) {
            return response()->json([
                'success' => false,
                'message' => 'API key is required'
            ], 401);
        }
        
        $apiKey = ApiKey::where('key', $apiKeyValue)
            ->where('is_active', true)
            ->first();
        
        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or inactive API key'
            ], 401);
        }
        
        // Update last used timestamp
        $apiKey->update(['last_used_at' => now()]);
        
        // Validate lead data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'company' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);
        
        // Create lead
        $lead = Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'new',
            'source' => 'api',
            'created_by' => $apiKey->user_id,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Lead submitted successfully',
            'data' => $lead
        ], 201);
    }
}
