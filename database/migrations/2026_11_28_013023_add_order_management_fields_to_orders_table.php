<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_name')->nullable()->after('invoice_number');
            $table->string('customer_number')->nullable()->index()->after('customer_name');
            $table->text('fiscal_info')->nullable()->after('customer_number');
            $table->dateTime('ordered_at')->nullable()->after('fiscal_info');
            $table->text('delivery_address')->nullable()->after('ordered_at');
            $table->text('notes')->nullable()->after('delivery_address');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'customer_name',
                'customer_number',
                'fiscal_info',
                'ordered_at',
                'delivery_address',
                'notes',
            ]);
        });
    }
};