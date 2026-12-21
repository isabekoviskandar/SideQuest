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
    {
        Schema::create('quests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->integer('max_people');
            $table->string('address')->nullable();
            $table->json('location')->nullable();
            $table->string('cover_image')->nullable();
            $table->date('date');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->string('website')->nullable();
            $table->string('phone');
            $table->string('additional_phone')->nullable();
            $table->text('info');
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quests');
    }
};
