<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('category', 30)->index();
            $table->string('event_type', 80)->index();
            $table->nullableMorphs('subject');
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source', 80);
            $table->string('mode', 20)->default('simulation')->index();
            $table->string('deduplication_key', 191)->unique();
            $table->json('before_state')->nullable();
            $table->json('after_state')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_audit_logs');
    }
};
