<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users'); // Pesanan ini milik customer mana
            $table->integer('total_price');
            $table->string('status')->default('pending'); // 'pending', 'paid', 'shipped'
            $table->string('payment_method'); // Sesuai spek: 'prepaid' atau 'postpaid' 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
