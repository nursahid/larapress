<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 200);
            $table->string('slug', 200)->unique();
            $table->longText('content');
            $table->text('preview_content')->nullable();
            $table->string('image', 255)->nullable();
            $table->string('image_caption', 255)->nullable();
            $table->string('tags', 255)->nullable();
            $table->string('keywords', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('category', 120)->default('1')->index();
            $table->string('post_type', 30)->default('text'); // text | video | gallery
            $table->string('video_url', 255)->nullable();
            $table->string('status', 30)->default('publish')->index(); // publish | draft | scheduled
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedTinyInteger('visibility')->default(1)->index(); // 1: public, 2: member, 3: private
            $table->boolean('post_comment_status')->default(true);
            $table->string('author', 100)->default('Admin');
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_slider')->default(false)->index();
            $table->unsignedBigInteger('viewers')->default(0);
            $table->unsignedSmallInteger('read_time')->default(3);
            $table->string('difficulty_level', 30)->nullable(); // beginner | intermediate | advanced
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('blog_post_categories', function (Blueprint $table) {
            $table->bigIncrements('id_blog_cats');
            $table->unsignedBigInteger('blog_id');
            $table->unsignedBigInteger('category_id');

            $table->foreign('blog_id')->references('id')->on('blogs')->onDelete('cascade');
            $table->foreign('category_id')->references('category_id')->on('blog_category')->onDelete('cascade');
            $table->unique(['blog_id', 'category_id'], 'uniq_blog_category_pivot');
        });

        Schema::create('blog_post_tags', function (Blueprint $table) {
            $table->bigIncrements('id_blog_tags');
            $table->unsignedBigInteger('id_tag');
            $table->unsignedBigInteger('id_blog');

            $table->foreign('id_tag')->references('id_tag')->on('blog_tags')->onDelete('cascade');
            $table->foreign('id_blog')->references('id')->on('blogs')->onDelete('cascade');
            $table->unique(['id_tag', 'id_blog'], 'uniq_blog_tag_pivot');
        });

        Schema::create('blog_comments', function (Blueprint $table) {
            $table->bigIncrements('id_blog_comment');
            $table->unsignedBigInteger('parent_id')->default(0)->index();
            $table->unsignedBigInteger('id_blog')->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('comment_name', 150);
            $table->string('email', 190)->nullable();
            $table->string('url', 255)->nullable();
            $table->text('comments');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->foreign('id_blog')->references('id')->on('blogs')->onDelete('cascade');
        });

        Schema::create('blog_files', function (Blueprint $table) {
            $table->bigIncrements('id_blog_file');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('id_blog')->index();
            $table->string('file_type', 60)->default('attachment');
            $table->string('file_name', 255);
            $table->string('file_original_name', 255);
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('file_path', 255);
            $table->string('file_width_height', 50)->nullable();
            $table->unsignedInteger('count')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('id_blog')->references('id')->on('blogs')->onDelete('cascade');
        });

        Schema::create('blog_media_gallery', function (Blueprint $table) {
            $table->bigIncrements('id_media_gallery');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('media_gallery_type', 50)->default('image');
            $table->string('file_name', 255);
            $table->string('file_original_name', 255)->nullable();
            $table->string('file_path', 255);
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('alt_text', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('contributor_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('writing_experience')->nullable();
            $table->string('specialization', 200)->nullable();
            $table->text('samples')->nullable();
            $table->text('why_join')->nullable();
            $table->string('status', 30)->default('pending')->index(); // pending | approved | rejected
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contributor_applications');
        Schema::dropIfExists('blog_media_gallery');
        Schema::dropIfExists('blog_files');
        Schema::dropIfExists('blog_comments');
        Schema::dropIfExists('blog_post_tags');
        Schema::dropIfExists('blog_post_categories');
        Schema::dropIfExists('blogs');
    }
};
