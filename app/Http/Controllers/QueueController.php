<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class QueueController extends Controller
{
    /**
     * Display a listing of the queues.
     */
    public function index(): JsonResponse
{
    try {

        $queues = Queue::orderBy('queue_number', 'asc')->get();

        $currentQueue = Queue::where('status', 'called')
            ->orderBy('queue_number', 'asc')
            ->first();

        $waitingCount = Queue::where('status', 'waiting')->count();

        return response()->json([
            'queues' => $queues ?? [],
            'current_queue' => $currentQueue,
            'waiting_count' => $waitingCount ?? 0,
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'queues' => [],
            'current_queue' => null,
            'waiting_count' => 0,
            'error' => $e->getMessage()
        ], 200); // jangan 500
    }
}

    /**
     * Store a newly created queue in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'customer_name' => 'nullable|string|max:255',
        ]);

        // Get the last queue number
        $lastQueue = Queue::orderBy('queue_number', 'desc')->first();
        $nextNumber = $lastQueue ? $lastQueue->queue_number + 1 : 1;

        $queue = Queue::create([
            'queue_number' => $nextNumber,
            'status' => 'waiting',
            'customer_name' => $request->customer_name,
        ]);

        return response()->json([
            'message' => 'Nomor antrian berhasil dibuat',
            'queue' => $queue,
        ], 201);
    }

    /**
     * Call the next queue number.
     */
    public function next(): JsonResponse
    {
        // Mark current called queue as completed
        $currentCalled = Queue::where('status', 'called')->first();
        if ($currentCalled) {
            $currentCalled->update(['status' => 'completed']);
        }

        // Get next waiting queue
        $nextQueue = Queue::where('status', 'waiting')
            ->orderBy('queue_number', 'asc')
            ->first();

        if ($nextQueue) {
            $nextQueue->update(['status' => 'called']);
            
            return response()->json([
                'message' => 'Antrian dipanggil',
                'queue' => $nextQueue,
            ]);
        }

        return response()->json([
            'message' => 'Tidak ada antrian menunggu',
            'queue' => null,
        ]);
    }

    /**
     * Go to previous queue number.
     */
    public function prev(): JsonResponse
    {
        // Get current called queue
        $currentCalled = Queue::where('status', 'called')->first();
        
        // Get the last completed queue
        $lastCompleted = Queue::where('status', 'completed')
            ->orderBy('queue_number', 'desc')
            ->first();

        if ($currentCalled && $lastCompleted) {
            // Mark current as waiting again
            $currentCalled->update(['status' => 'waiting']);
            
            // Mark last completed as called
            $lastCompleted->update(['status' => 'called']);
            
            return response()->json([
                'message' => 'Kembali ke antrian sebelumnya',
                'queue' => $lastCompleted,
            ]);
        }

        // If no completed queue, just get the first waiting
        if (!$currentCalled) {
            $firstWaiting = Queue::where('status', 'waiting')
                ->orderBy('queue_number', 'asc')
                ->first();
            
            if ($firstWaiting) {
                $firstWaiting->update(['status' => 'called']);
                
                return response()->json([
                    'message' => 'Antrian dipanggil',
                    'queue' => $firstWaiting,
                ]);
            }
        }

        return response()->json([
            'message' => 'Tidak ada antrian sebelumnya',
            'queue' => null,
        ]);
    }

    /**
     * Reset all queues.
     */
    public function reset(): JsonResponse
    {
        // Delete all completed queues
        Queue::where('status', 'completed')->delete();
        
        // Reset all waiting and called to delete
        Queue::whereIn('status', ['waiting', 'called'])->delete();

        return response()->json([
            'message' => 'Antrian telah direset',
        ]);
    }

    /**
     * Get current queue info.
     */
    public function current(): JsonResponse
    {
        $currentQueue = Queue::where('status', 'called')->first();
        
        return response()->json([
            'current_queue' => $currentQueue,
            'waiting_count' => Queue::where('status', 'waiting')->count(),
        ]);
    }
}
