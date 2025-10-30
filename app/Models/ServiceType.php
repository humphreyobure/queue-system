<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'prefix',
        'estimated_time',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    // Relationships
    public function queues()
    {
        return $this->hasMany(Queue::class);
    }

    public function counters()
    {
        return $this->hasMany(Counter::class);
    }
}