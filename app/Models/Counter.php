<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'service_type_id',
        'status',
        'current_queue_id',
    ];

    // Relationships
    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function currentQueue()
    {
        return $this->belongsTo(Queue::class, 'current_queue_id');
    }

    public function queues()
    {
        return $this->hasMany(Queue::class);
    }
}