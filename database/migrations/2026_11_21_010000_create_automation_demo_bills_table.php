<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_demo_bills', function (Blueprint $table): void {
            $table->id();
            $table->string('customer_name');
            $table->decimal('amount', 12, 2);
            $table->date('due_date');
            $table->enum('status', ['Pending', 'Overdue', 'Paid'])->default('Pending');
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_demo_bills');
    }
};
