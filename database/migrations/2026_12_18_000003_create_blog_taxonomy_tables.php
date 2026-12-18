<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_category', function (Blueprint $table) {
            $table->bigIncrements('category_id');
            $table->string('category_name', 150);
            $table->string('category_slug', 170)->unique();
            $table->unsignedBigInteger('category_parent')->default(0)->index();
            $table->text('category_description')->nullable();
            $table->integer('category_order')->default(0);
            $table->boolean('show_on_menu')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('blog_tags', function (Blueprint $table) {
            $table->bigIncrements('id_tag');
            $table->string('tag_name', 100);
            $table->string('tag_slug', 120)->unique();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_tags');
        Schema::dropIfExists('blog_category');
    }
};
