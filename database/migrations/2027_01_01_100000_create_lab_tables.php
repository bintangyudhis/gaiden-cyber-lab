<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_modules', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('owasp_category');
            $table->string('difficulty')->default('mudah');
            $table->unsignedInteger('points')->default(100);
            $table->text('description');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('module_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lab_module_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('points_awarded');
            $table->timestamp('completed_at');
            $table->timestamps();
            $table->unique(['user_id', 'lab_module_id']);
        });

        // Data dummy khusus lab. Bukan data pengguna asli.
        Schema::create('lab_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->unsignedInteger('price');
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });

        Schema::create('lab_comments', function (Blueprint $table) {
            $table->id();
            $table->string('author_name');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_comments');
        Schema::dropIfExists('lab_products');
        Schema::dropIfExists('module_completions');
        Schema::dropIfExists('lab_modules');
    }
};
