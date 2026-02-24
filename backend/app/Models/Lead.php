<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'company', 'status', 
        'notes', 'campaign_id', 'assigned_to', 'created_by',
        'source', 'custom_fields'
    ];
    
    protected $casts = [
        'custom_fields' => 'array',
    ];
    
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
    
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
