<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salon_expenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organ_id')
                ->constrained('organs')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');
            $table->unsignedBigInteger('amount');
            $table->date('expense_date');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salon_expenses');
    }
};