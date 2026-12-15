<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('application_files');

        $columnsToDrop = array_values(array_filter(
            ['logo', 'file_path'],
            fn (string $column): bool => Schema::hasColumn('applications', $column)
        ));

        if ($columnsToDrop !== []) {
            Schema::table('applications', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (! Schema::hasColumn('applications', 'logo')) {
                $table->string('logo')->nullable()->after('cover_image');
            }
            if (! Schema::hasColumn('applications', 'file_path')) {
                $table->string('file_path')->nullable()->after('cover_image');
            }
        });

        if (! Schema::hasTable('application_files')) {
            Schema::create('application_files', function (Blueprint $table) {
                $table->id();
                $table->foreignId('application_id')->constrained()->cascadeOnDelete();
                $table->string('file_name');
                $table->string('file_path');
                $table->unsignedBigInteger('file_size')->nullable();
                $table->string('version')->nullable();
                $table->timestamps();
            });
        }
    }
};
