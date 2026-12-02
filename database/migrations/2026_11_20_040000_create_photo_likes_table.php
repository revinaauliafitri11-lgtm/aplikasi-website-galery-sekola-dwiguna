<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photo_likes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('photo_id')->constrained()->cascadeOnDelete();
            $table->string('visitor_id', 64);
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->unique(['photo_id', 'visitor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_likes');
    }
};
