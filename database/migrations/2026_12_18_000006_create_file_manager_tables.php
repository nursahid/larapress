<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('file_folders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->default(0)->index();
            $table->string('name', 120);
            $table->string('slug', 140);
            $table->string('path', 255)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('files', function (Blueprint $table) {
            $table->bigIncrements('id_file');
            $table->foreignId('folder_id')->nullable()->constrained('file_folders')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('file_title', 255);
            $table->string('file_name', 255);
            $table->string('file_original_name', 255)->nullable();
            $table->text('file_description')->nullable();
            $table->string('file_type', 60)->default('other')->index(); // image | document | archive | video | audio | other
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('file_path', 255);
            $table->string('file_width_height', 50)->nullable();
            $table->string('disk', 40)->default('public');
            $table->string('alt_text', 255)->nullable();
            $table->boolean('status')->default(true)->index();
            $table->unsignedInteger('download_count')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
        Schema::dropIfExists('file_folders');
    }
};
