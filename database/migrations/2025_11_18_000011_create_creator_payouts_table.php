<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('creator_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creator_id')->constrained('users')->onDelete('cascade');
            $table->integer('tokens_withdrawn');
            $table->decimal('amount_paid',10,2);
            $table->enum('method',['mpesa','bank','paypal','crypto']);
            $table->enum('status',['pending','paid','failed']);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('creator_payouts');
    }
};
