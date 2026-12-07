<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->nullable();
                $table->text('excerpt')->nullable();
                $table->longText('content');
                $table->string('image')->nullable();
                $table->string('status', 20)->default('active')->index();
                $table->date('publish_date')->nullable()->index();
                $table->string('author_name')->nullable()->default('Pearlcon Editorial');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Keep data intact
    }
};
