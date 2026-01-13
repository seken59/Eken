<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->decimal('total_amount', 10, 2);
            $table->integer('installment_count'); // Taksit sayısı
            $table->integer('paid_installments')->default(0); // Ödenen taksit sayısı
            $table->date('start_date');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installments');
    }
};
