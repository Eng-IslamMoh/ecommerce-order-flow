<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\OrderStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
    $table->id();

    $table->decimal('total_amount', 10, 2);

    $table->enum('status', array_map(
        static fn (OrderStatus $status) => $status->value,
        OrderStatus::cases(),
    ))->default(OrderStatus::COMPLETED->value);

    $table->timestamp('refunded_at')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
