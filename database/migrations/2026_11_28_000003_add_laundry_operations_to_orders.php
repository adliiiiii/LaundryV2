<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->after('customer_phone')->constrained('users')->nullOnDelete();
            $table->string('pickup_method')->default('ambil_di_outlet')->after('notes');
            $table->string('delivery_status')->nullable()->after('pickup_method');
            $table->decimal('delivery_fee', 12, 2)->default(0)->after('delivery_status');
            $table->string('payment_method')->nullable()->after('delivery_fee');
            $table->string('payment_status')->default('belum_lunas')->after('payment_method');
            $table->decimal('paid_amount', 12, 2)->default(0)->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['created_by']);
            $table->dropColumn(['customer_id', 'created_by', 'pickup_method', 'delivery_status', 'delivery_fee', 'payment_method', 'payment_status', 'paid_amount']);
        });
    }
};
