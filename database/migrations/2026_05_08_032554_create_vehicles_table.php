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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('category_id')->constrained('vehicle_categories')->onDelete('restrict');
            $table->foreignUuid('brand_id')->constrained('vehicle_brands')->onDelete('restrict');
            $table->foreignUuid('model_id')->constrained('vehicle_models')->onDelete('restrict');
            $table->foreignUuid('branch_id')->nullable()->constrained('branches')->onDelete('set null');
            $table->string('plate_number')->unique();
            $table->string('chassis_number')->unique()->nullable();
            $table->string('engine_number')->unique()->nullable();
            $table->year('year');
            $table->string('color');
            $table->integer('mileage')->default(0);
            $table->decimal('daily_rate', 12, 2);
            $table->enum('transmission', ['automatic', 'manual'])->default('automatic');
            $table->integer('total_seats');
            $table->boolean('has_ac')->default(true);
            $table->enum('status', ['available', 'rented', 'maintenance', 'inactive'])->default('available');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status']);
            $table->index(['category_id', 'status']);
            $table->index(['branch_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
