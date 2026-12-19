<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Bai 6.5.2: doi ten cot headline thanh title va them cot slug
// php artisan make:migration edit_news_table
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->renameColumn('headline', 'title');
            $table->string('slug')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->renameColumn('title', 'headline');
            $table->dropColumn('slug');
        });
    }
};
