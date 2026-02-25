<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('call_id')->nullable()->constrained('calls')->nullOnDelete();
            $table->enum('type', ['J+2', 'J+7', 'J+21', 'custom'])->default('custom');
            $table->timestamp('scheduled_for');
            $table->enum('status', ['scheduled', 'sent', 'cancelled', 'failed'])->default('scheduled');
            $table->foreignId('email_id')->nullable()->constrained('emails')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('status');
            $table->index('scheduled_for');
            $table->index('lead_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
