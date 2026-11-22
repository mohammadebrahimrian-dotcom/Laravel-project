<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simcards', function (Blueprint $table): void {
            $table->timestamp('last_activity_at')->nullable();
            $table->string('last_activity_source', 80)->nullable();
            $table->timestamp('last_activity_verified_at')->nullable();
            $table->timestamp('inactivity_warning_sent_at')->nullable();
            $table->timestamp('dormant_candidate_at')->nullable();
            $table->timestamp('inactivation_approved_at')->nullable();
            $table->foreignId('inactivation_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('inactivated_at')->nullable();
            $table->string('inactivation_reason')->nullable();
            $table->boolean('automatic_inactivation_exempt')->default(true);

            $table->index(
                ['status', 'automatic_inactivation_exempt', 'last_activity_at'],
                'sim_lifecycle_candidates_idx',
            );
        });
    }

    public function down(): void
    {
        Schema::table('simcards', function (Blueprint $table): void {
            $table->dropIndex('sim_lifecycle_candidates_idx');
            $table->dropForeign(['inactivation_approved_by']);
            $table->dropColumn([
                'last_activity_at',
                'last_activity_source',
                'last_activity_verified_at',
                'inactivity_warning_sent_at',
                'dormant_candidate_at',
                'inactivation_approved_at',
                'inactivation_approved_by',
                'inactivated_at',
                'inactivation_reason',
                'automatic_inactivation_exempt',
            ]);
        });
    }
};
