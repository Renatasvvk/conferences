<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users_conferences', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('conference_id')->constrained('conferences')->cascadeOnDelete();
            $table->primary(['user_id', 'conference_id']);
            $table->index('conference_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users_conferences');
    }
};
