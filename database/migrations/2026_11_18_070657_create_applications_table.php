<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('developer')->nullable();

            $table->string('version')->default('1.0.0');
            $table->string('platform')->default('Windows');

            $table->string('short_description', 255)->nullable();
            $table->longText('description')->nullable();

            $table->unsignedBigInteger('price')->default(0);
            $table->boolean('is_free')->default(false);

            $table->string('cover_image')->nullable();
            $table->string('file_path')->nullable();

            $table->enum('status', [
                'draft',
                'published'
            ])->default('draft');

            $table->unsignedInteger('downloads_count')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};