<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_package_id')->constrained('donation_packages')->cascadeOnDelete();
            $table->string('order_code')->unique();
            $table->string('transaction_id')->nullable();
            $table->string('status')->default('pending');
            $table->decimal('amount', 12, 2);
            $table->integer('ecoin');
            $table->string('currency', 8)->default('BRL');
            $table->string('player_id');
            $table->unsignedBigInteger('player_user_num')->nullable();
            $table->string('player_email')->nullable();
            $table->string('player_name')->nullable();
            $table->string('payer_document')->nullable();
            $table->string('payer_phone')->nullable();
            $table->string('payment_url')->nullable();
            $table->string('digitable_line')->nullable();
            $table->text('qr_code')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('credited_at')->nullable();
            $table->json('payload')->nullable();
            $table->json('response')->nullable();
            $table->timestamps();
            $table->index(['status', 'transaction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_orders');
    }
};
