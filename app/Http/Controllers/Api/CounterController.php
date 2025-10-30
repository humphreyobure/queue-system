<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Counter;

class CounterController extends Controller
{
    public function index()
    {
        $counters = Counter::with(['serviceType', 'currentQueue'])->get();
        
        return response()->json([
            'counters' => $counters
        ]);
    }
}