<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Models\ServiceType;
use App\Events\QueueUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
    /**
     * Get all queues with filters
     */
    public function index(Request $request)
    {
        $query = Queue::with(['serviceType', 'counter'])
            ->orderBy('created_at', 'desc');

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by service type
        if ($request->has('service_type_id')) {
            $query->where('service_type_id', $request->service_type_id);
        }

        $queues = $query->get();

        return response()->json([
            'queues' => $queues
        ]);
    }

    /**
     * Create new queue entry (Kiosk check-in)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_type_id' => 'required|exists:service_types,id',
            'patient_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $serviceType = ServiceType::findOrFail($validated['service_type_id']);
        
        $queue = DB::transaction(function () use ($serviceType, $validated) {
            // Find last queue for this service TODAY
            $lastQueue = Queue::where('service_type_id', $serviceType->id)
                ->whereDate('created_at', today())
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            $nextNumber = $lastQueue ? (intval(substr($lastQueue->ticket_number, 1)) + 1) : 1;
            
            // Generate unique ticket with timestamp if duplicate
            $ticketNumber = $serviceType->prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            
            // If ticket exists (from previous day), add date suffix
            if (Queue::where('ticket_number', $ticketNumber)->exists()) {
                $ticketNumber = $serviceType->prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT) . '-' . date('md');
            }

            return Queue::create([
                'ticket_number' => $ticketNumber,
                'service_type_id' => $serviceType->id,
                'patient_name' => $validated['patient_name'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'status' => 'waiting',
            ]);
        });

        $queue->load(['serviceType', 'counter']);

        $position = Queue::where('service_type_id', $serviceType->id)
            ->where('status', 'waiting')
            ->where('id', '<=', $queue->id)
            ->count();

        $estimatedWait = $position * $serviceType->estimated_time;

        return response()->json([
            'queue' => $queue,
            'position' => $position,
            'estimated_wait' => $estimatedWait,
            'message' => 'Queue created successfully'
        ], 201);
    }

    /**
     * Call next queue in line
     */
    public function callNext(Request $request)
    {
        $validated = $request->validate([
            'counter_id' => 'required|exists:counters,id',
        ]);

        $counter = \App\Models\Counter::with('serviceType')->findOrFail($validated['counter_id']);

        // Find next waiting queue for this service type
        $queue = Queue::where('service_type_id', $counter->service_type_id)
            ->where('status', 'waiting')
            ->orderBy('created_at', 'asc')
            ->first();

        if (!$queue) {
            return response()->json([
                'message' => 'No queues waiting for this service'
            ], 404);
        }

        // Update queue
        $queue->update([
            'status' => 'called',
            'counter_id' => $counter->id,
            'called_at' => now(),
        ]);

        // Update counter
        $counter->update([
            'current_queue_id' => $queue->id
        ]);

        // Reload relationships
        $queue->load(['serviceType', 'counter']);

        // Broadcast to all connected clients
        broadcast(new QueueUpdated($queue));

        return response()->json([
            'queue' => $queue,
            'message' => 'Queue called successfully'
        ]);
    }

    /**
     * Mark queue as completed
     */
    public function complete($id)
    {
        $queue = Queue::findOrFail($id);

        $queue->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Clear counter's current queue
        if ($queue->counter_id) {
            $queue->counter->update([
                'current_queue_id' => null
            ]);
        }

        return response()->json([
            'queue' => $queue,
            'message' => 'Queue completed successfully'
        ]);
    }

    /**
     * Get statistics
     */
    public function stats()
    {
        $stats = [
            'waiting' => Queue::where('status', 'waiting')->count(),
            'called' => Queue::where('status', 'called')->count(),
            'serving' => Queue::where('status', 'serving')->count(),
            'completed_today' => Queue::where('status', 'completed')
                ->whereDate('completed_at', today())
                ->count(),
            'average_wait_time' => $this->calculateAverageWaitTime(),
        ];

        return response()->json($stats);
    }

    private function calculateAverageWaitTime()
    {
        $completed = Queue::where('status', 'completed')
            ->whereDate('completed_at', today())
            ->get();

        if ($completed->isEmpty()) {
            return 0;
        }

        $totalWait = $completed->sum(function ($queue) {
            return $queue->called_at?->diffInMinutes($queue->created_at) ?? 0;
        });

        return round($totalWait / $completed->count());
    }
}