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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->string('reference_number')->unique();
        $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->date('payment_date');
        $table->decimal('amount', 10, 2);
        $table->string('payment_method');
        $table->string('status')->default('Paid');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
