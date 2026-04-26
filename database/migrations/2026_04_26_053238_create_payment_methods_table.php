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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "Bank Central Asia", "Gopay"
            $table->enum('type', ['cash', 'qris', 'ewallet', 'bank']);
            $table->string('provider')->nullable(); // e.g. "BCA", "GOPAY"
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('image_path')->nullable(); // for QRIS specific images
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
