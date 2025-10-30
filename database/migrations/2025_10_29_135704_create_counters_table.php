<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counters', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // "Counter 1"
            $table->foreignId('service_type_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['open', 'closed', 'break'])->default('open');
            $table->foreignId('current_queue_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counters');
    }
};