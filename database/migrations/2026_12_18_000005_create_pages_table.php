<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 160)->unique();
            $table->string('type', 30)->default('front'); // front | member
            $table->string('keywords', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('link', 200)->nullable();
            $table->longText('content');
            $table->longText('fresh_content')->nullable();
            $table->string('template', 60)->default('default');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
