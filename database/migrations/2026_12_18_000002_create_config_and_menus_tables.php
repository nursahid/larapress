<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('config_category', function (Blueprint $table) {
            $table->id();
            $table->string('category_name', 120);
            $table->unsignedInteger('category_order')->default(1);
            $table->timestamps();
        });

        Schema::create('config', function (Blueprint $table) {
            $table->id();
            $table->string('config_name', 120)->unique();
            $table->longText('config_value')->nullable();
            $table->unsignedBigInteger('config_category')->default(1)->index();
            $table->boolean('config_core')->default(false);
            $table->string('jenis', 40)->default('input');
            $table->unsignedInteger('config_order')->default(99);
            $table->string('config_description', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('menu_group', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('slug', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->default(0)->index();
            $table->unsignedBigInteger('group_id')->default(1)->index();
            $table->string('title', 100);
            $table->string('url', 255);
            $table->string('icon', 80)->nullable();
            $table->string('target', 20)->default('_self');
            $table->integer('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
        Schema::dropIfExists('menu_group');
        Schema::dropIfExists('config');
        Schema::dropIfExists('config_category');
    }
};
