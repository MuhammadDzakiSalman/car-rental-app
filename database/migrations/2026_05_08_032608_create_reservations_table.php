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
        Schema::create('reservations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('customer_id')->constrained('customers')->onDelete('restrict');
            $table->foreignUuid('vehicle_id')->constrained('vehicles')->onDelete('restrict');
            $table->foreignUuid('pickup_branch_id')->constrained('branches')->onDelete('restrict');
            $table->foreignUuid('return_branch_id')->constrained('branches')->onDelete('restrict');
            $table->dateTime('pickup_datetime');
            $table->dateTime('return_datetime');
            $table->decimal('total_amount', 12, 2);
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'expired', 'converted'])->default('pending');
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
        Schema::dropIfExists('reservations');
    }
};
