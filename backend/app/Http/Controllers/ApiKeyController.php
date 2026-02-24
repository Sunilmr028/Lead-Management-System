<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;

class ApiKeyController extends Controller
{
    public function index()
    {
        $apiKeys = ApiKey::where('user_id', auth()->id())->get();
        
        return response()->json([
            'success' => true,
            'data' => $apiKeys
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $apiKey = ApiKey::create([
            'name' => $validated['name'],
            'key' => ApiKey::generate(),
            'user_id' => auth()->id(),
            'is_active' => true,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'API key created successfully',
            'data' => $apiKey
        ], 201);
    }
    
    public function destroy(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        $apiKey->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'API key deleted successfully'
        ]);
    }
    
    public function toggle(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        $apiKey->update(['is_active' => !$apiKey->is_active]);
        
        return response()->json([
            'success' => true,
            'message' => 'API key status updated',
            'data' => $apiKey
        ]);
    }
}
