<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->string('counterparty'); // Kişi veya Kurum
            $table->enum('type', ['receivable', 'payable']); // Alacak / Borç
            $table->decimal('amount', 10, 2);
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_settled')->default(false); // Ödendi/Tahsil edildi mi?
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};
