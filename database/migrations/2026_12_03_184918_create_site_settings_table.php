<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_setting', function (Blueprint $table) {
            $table->id();

            $table->string('section')->unique();
            $table->string('selection_type')->default('latest');
            $table->json('selected_ids')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_setting');
    }
};