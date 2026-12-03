<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salon_equipment_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('salon_equipment_id')
                ->constrained('salon_equipments')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['salon_equipment_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salon_equipment_user');
    }
};