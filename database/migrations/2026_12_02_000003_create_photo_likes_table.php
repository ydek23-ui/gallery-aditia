<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photo_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('photo_id')->constrained()->cascadeOnDelete();
            $table->string('client_id', 64);
            $table->timestamps();

            $table->unique(['photo_id', 'client_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_likes');
    }
};
