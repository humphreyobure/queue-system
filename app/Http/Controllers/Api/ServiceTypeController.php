<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;

class ServiceTypeController extends Controller
{
    public function index()
    {
        $serviceTypes = ServiceType::where('active', true)->get();
        
        return response()->json([
            'service_types' => $serviceTypes
        ]);
    }
}