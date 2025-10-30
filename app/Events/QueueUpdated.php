<?php

namespace App\Events;

use App\Models\Queue;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Support\Facades\Log;

class QueueUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets;

    // Declare all public properties
    public $queueId;
    public $ticketNumber;
    public $serviceTypeName;
    public $status;
    public $counterId;
    public $counterName;
    public $patientName;

    public function __construct(Queue $queue)
    {
        // Load relationships if not already loaded
        if (!$queue->relationLoaded('serviceType')) {
            $queue->load('serviceType');
        }
        if (!$queue->relationLoaded('counter')) {
            $queue->load('counter');
        }
        
        // Store the data we need
        $this->queueId = $queue->id;
        $this->ticketNumber = $queue->ticket_number;
        $this->serviceTypeName = $queue->serviceType->name;
        $this->status = $queue->status;
        $this->counterId = $queue->counter_id;
        $this->counterName = $queue->counter?->name;
        $this->patientName = $queue->patient_name;

        // Debug log
        Log::info('QueueUpdated event created', [
            'ticket' => $this->ticketNumber,
            'status' => $this->status,
            'counter' => $this->counterName,
        ]);
    }

    public function broadcastOn(): Channel
    {
        return new Channel('queue-updates');
    }

    public function broadcastAs(): string
    {
        return 'queue.updated';
    }

    public function broadcastWith(): array
    {
        // Return flat data structure
        $data = [
            'id' => $this->queueId,
            'ticket_number' => $this->ticketNumber,
            'service_type' => $this->serviceTypeName,
            'status' => $this->status,
            'counter_id' => $this->counterId,
            'counter_name' => $this->counterName,
            'patient_name' => $this->patientName,
        ];

        // Debug log
        Log::info('Broadcasting queue update', $data);

        return $data;
    }
}