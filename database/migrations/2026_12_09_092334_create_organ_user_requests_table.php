<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organ_user_requests', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('source_request_id')->nullable()->index();

            $table->foreignId('organ_id')
                ->constrained('organs')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('manager_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('manager_status', [
                'approved',
                'rejected'
            ])->default('approved');

            $table->enum('user_status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->enum('status', [
                'pending_user',
                'approved',
                'rejected'
            ])->default('pending_user');

            $table->timestamp('manager_responded_at')->nullable();
            $table->timestamp('user_responded_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['source_request_id', 'organ_id', 'user_id'],
                'organ_user_request_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organ_user_requests');
    }
};
