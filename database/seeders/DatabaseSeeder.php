<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use App\Models\Counter;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Service Types
        $services = [
            ['name' => 'General Consultation', 'prefix' => 'A', 'estimated_time' => 15],
            ['name' => 'Laboratory Tests', 'prefix' => 'B', 'estimated_time' => 10],
            ['name' => 'Pharmacy', 'prefix' => 'C', 'estimated_time' => 5],
            ['name' => 'X-Ray Department', 'prefix' => 'D', 'estimated_time' => 20],
        ];

        foreach ($services as $service) {
            ServiceType::create($service);
        }

        // Create Counters
        $counters = [
            ['name' => 'Counter 1', 'service_type_id' => 1, 'status' => 'open'],
            ['name' => 'Counter 2', 'service_type_id' => 1, 'status' => 'open'],
            ['name' => 'Counter 3', 'service_type_id' => 2, 'status' => 'open'],
            ['name' => 'Counter 4', 'service_type_id' => 3, 'status' => 'open'],
            ['name' => 'Counter 5', 'service_type_id' => 4, 'status' => 'open'],
        ];

        foreach ($counters as $counter) {
            Counter::create($counter);
        }

        echo "✅ Seeded: " . count($services) . " services, " . count($counters) . " counters\n";
    }
}