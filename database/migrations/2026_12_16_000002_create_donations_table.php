<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->string('donor_name');
            $table->string('donor_email')->nullable();
            $table->string('donor_phone', 30)->nullable();
            $table->unsignedBigInteger('amount');
            $table->text('message')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->string('status', 20)->default('pending'); // pending | paid | failed
            $table->string('payment_method', 30)->nullable(); // bsi_va | qris | transfer
            $table->string('reference')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
