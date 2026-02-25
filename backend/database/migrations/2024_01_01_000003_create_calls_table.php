<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('note')->nullable();
            $table->timestamp('call_time');
            $table->unsignedInteger('duration')->default(0)->comment('seconds');
            $table->enum('outcome', ['pas de réponse', 'intéressé', 'pas intéressé', 'à rappeler'])->default('pas de réponse');
            $table->timestamp('created_at')->useCurrent();

            $table->index('lead_id');
            $table->index('outcome');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calls');
    }
};
