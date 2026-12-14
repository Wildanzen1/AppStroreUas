<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_featured', function (Blueprint $table) {
            $table->id();
            $table->json('popular')->nullable();
            $table->json('updated')->nullable();
            $table->json('recent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_featured');
    }
};
