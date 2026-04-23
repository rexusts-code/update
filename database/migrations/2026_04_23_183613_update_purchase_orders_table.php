<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->string('po_number')->unique();
            $table->foreignId('supplier_id')->constrained();
            $table->date('order_date');
            $table->string('status')->default('pending'); // pending, received, cancelled
            $table->decimal('total_amount', 15, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            //
        });
    }
};
