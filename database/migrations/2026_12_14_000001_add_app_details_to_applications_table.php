<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->text('whats_new')->nullable()->after('description');
            $table->json('features')->nullable()->after('whats_new');
            $table->json('downloads')->nullable()->after('platform');
            $table->json('screenshots')->nullable()->after('cover_image');
            $table->string('logo')->nullable()->after('cover_image');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['whats_new', 'features', 'downloads', 'screenshots', 'logo']);
        });
    }
};
