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
        Schema::create('e_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('booking_code')->unique();
            $table->string('qr_code_path'); // stored path to QR image
            $table->string('customer_name');
            $table->date('visit_date');
            $table->integer('quantity');
            $table->enum('ticket_type', ['general', 'school'])->default('general');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->enum('usage_status', ['unused', 'used', 'cancelled'])->default('unused');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_tickets');
    }
};
