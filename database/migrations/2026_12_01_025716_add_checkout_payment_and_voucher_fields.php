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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_name')->nullable()->after('booking_code');
            $table->string('customer_email')->nullable()->after('customer_name');
            $table->string('customer_phone')->nullable()->after('customer_email');
            $table->date('visit_date')->nullable()->after('customer_phone');
            $table->text('notes')->nullable()->after('status');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('snap_token')->nullable()->after('midtrans_transaction_id');
            $table->string('payment_type')->nullable()->after('status');
            $table->timestamp('paid_at')->nullable()->after('response');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->string('code')->unique()->after('id');
            $table->string('type')->default('fixed')->after('code');
            $table->decimal('value', 12, 2)->default(0)->after('type');
            $table->decimal('max_discount', 12, 2)->nullable()->after('value');
            $table->decimal('min_transaction', 12, 2)->nullable()->after('max_discount');
            $table->boolean('is_active')->default(true)->after('min_transaction');
            $table->timestamp('expires_at')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'customer_name',
                'customer_email',
                'customer_phone',
                'visit_date',
                'notes',
            ]);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['snap_token', 'payment_type', 'paid_at']);
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn([
                'code',
                'type',
                'value',
                'max_discount',
                'min_transaction',
                'is_active',
                'expires_at',
            ]);
        });
    }
};
