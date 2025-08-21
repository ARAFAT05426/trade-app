<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();

            // Admin controls
            $table->integer('sort_order')->default(0)->index();
            $table->string('status', 20)->default('active')->index();

            // Core package info
            $table->string('program_type')->nullable();    // e.g. "No Challenge", "Evaluation", etc.
            $table->string('label')->nullable();           // e.g. "$10,000"
            $table->unsignedBigInteger('starting_balance')->default(0); // e.g. 10000

            // Default leverage / discount (can be overridden at phase level)
            $table->string('leverage')->nullable();        // e.g. "1:100"
            $table->decimal('reset_discount_percent', 5, 2)->nullable();

            // Flexible settings (JSON blob for future rules)
            $table->json('rules')->nullable();
            // example: {"consistency_bps":2000,"news_trading":true}

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
