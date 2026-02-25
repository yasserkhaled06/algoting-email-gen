<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email')->unique();
            $table->string('phone', 30)->nullable();
            $table->string('source', 100)->nullable();
            $table->enum('status', ['nouveau', 'contacté', 'intéressé', 'converti', 'perdu'])->default('nouveau');
            $table->text('notes')->nullable();
            $table->boolean('consent_email')->default(false);
            $table->string('unsubscribe_token', 64)->unique()->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
