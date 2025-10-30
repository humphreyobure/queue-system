<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique(); // "A042"
            $table->foreignId('service_type_id')->constrained()->cascadeOnDelete();
            $table->string('patient_name')->nullable();
            $table->string('phone')->nullable();
            $table->enum('status', ['waiting', 'called', 'serving', 'completed', 'cancelled'])->default('waiting');
            $table->foreignId('counter_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            // Indexes for performance
            $table->index('status');
            $table->index('service_type_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};