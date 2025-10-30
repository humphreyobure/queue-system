<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'service_type_id',
        'patient_name',
        'phone',
        'status',
        'counter_id',
        'called_at',
        'completed_at',
    ];

    protected $casts = [
        'called_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function counter()
    {
        return $this->belongsTo(Counter::class);
    }

    // Scopes for easy filtering
    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeCalled($query)
    {
        return $query->where('status', 'called');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Calculate position in queue
    public function getPositionAttribute()
    {
        return Queue::where('service_type_id', $this->service_type_id)
            ->where('status', 'waiting')
            ->where('created_at', '<', $this->created_at)
            ->count() + 1;
    }
}