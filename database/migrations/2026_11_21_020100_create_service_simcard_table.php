<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_simcard', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('simcard_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->timestamp('activated_at');
            $table->timestamp('expires_at')->nullable();
            $table->boolean('auto_renew')->default(false);
            $table->string('status', 30)->default('Active');
            $table->timestamp('last_renewed_at')->nullable();
            $table->timestamp('expiration_warning_sent_at')->nullable();
            $table->timestamp('renewal_failed_at')->nullable();
            $table->string('renewal_failure_reason')->nullable();
            $table->timestamps();

            $table->unique(['simcard_id', 'service_id']);
            $table->index(['status', 'expires_at'], 'package_lifecycle_candidates_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_simcard');
    }
};
