<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')
                ->constrained('packages')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('phase_number'); // 1, 2, 3... or 0 for "Funded"
            $table->string('phase_label')->nullable();   // e.g. "Phase 1", "Funded"

            // Limits / rules
            $table->boolean('time_limit_unlimited')->default(true);
            $table->unsignedInteger('time_limit_days')->nullable();

            $table->decimal('max_daily_loss_percent', 5, 2)->nullable();
            $table->decimal('max_overall_loss_percent', 5, 2)->nullable();
            $table->decimal('profit_target_percent', 5, 2)->nullable();
            $table->decimal('profit_share_percent', 5, 2)->nullable();

            $table->string('leverage')->nullable();
            $table->decimal('reset_discount_percent', 5, 2)->nullable();

            // One-time fee (supporting both fixed + refund + none)
            $table->string('one_time_fee_type')->default('active');
            $table->unsignedInteger('one_time_fee_cents')->nullable();

            // Flexible JSON for extra attributes (admin-defined)
            $table->json('attributes')->nullable();
            // example: {"scaling_plan":true,"max_open_positions":5}

            $table->unique(['package_id', 'phase_number']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_phases');
    }
};
