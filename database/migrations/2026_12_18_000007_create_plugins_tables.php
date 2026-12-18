<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plugins', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('name', 160);
            $table->text('description')->nullable();
            $table->string('version', 30)->default('1.0.0');
            $table->string('author', 120)->nullable();
            $table->string('author_url', 255)->nullable();
            $table->string('entry_class', 255); // Contoh: App\Plugins\AiWriterGemini\Plugin
            $table->string('icon', 80)->default('fa-solid fa-plug');
            $table->boolean('is_active')->default(false)->index();
            $table->boolean('is_core')->default(false);
            $table->string('requires_php', 20)->default('8.3');
            $table->string('requires_larapress', 20)->default('1.0');
            $table->json('manifest_json')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('plugin_options', function (Blueprint $table) {
            $table->id();
            $table->string('plugin_slug', 120)->index();
            $table->string('option_key', 120);
            $table->longText('option_value')->nullable();
            $table->boolean('autoload')->default(true);
            $table->timestamps();

            $table->foreign('plugin_slug')->references('slug')->on('plugins')->onDelete('cascade');
            $table->unique(['plugin_slug', 'option_key'], 'uniq_plugin_option');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plugin_options');
        Schema::dropIfExists('plugins');
    }
};
