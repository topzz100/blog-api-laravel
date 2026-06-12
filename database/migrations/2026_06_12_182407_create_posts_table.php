<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
        //   $table->uuid('id')->primary();
        //     $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
        //     $table->foreignUuid('category_id')->constrained()->cascadeOnDelete();
        //     $table->string('title');
        //     $table->string('slug')->unique();
        //     $table->text('body');
        //     $table->string('status')->default('draft'); // draft, published
        //     $table->timestamp('published_at')->nullable();
        //     $table->timestamps();
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('body');
            $table->string('image')->nullable();
            $table->string('status')->default('draft'); // draft, published
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
