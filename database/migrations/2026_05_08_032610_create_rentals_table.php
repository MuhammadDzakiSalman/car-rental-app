<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('reservation_id')->nullable()->constrained('reservations')->onDelete('set null');
            $table->foreignUuid('customer_id')->constrained('customers')->onDelete('restrict');
            $table->foreignUuid('vehicle_id')->constrained('vehicles')->onDelete('restrict');
            $table->foreignUuid('pickup_branch_id')->constrained('branches')->onDelete('restrict');
            $table->foreignUuid('return_branch_id')->constrained('branches')->onDelete('restrict');
            $table->dateTime('pickup_datetime');
            $table->dateTime('return_datetime');
            $table->dateTime('actual_return_datetime')->nullable();
            $table->decimal('total_amount', 12, 2);
            $table->enum('status', ['pending', 'approved', 'active', 'completed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status']);
            $table->index(['pickup_datetime', 'return_datetime']);
            $table->index(['customer_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
