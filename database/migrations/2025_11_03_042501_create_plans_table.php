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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('monthly_word_limit')->default(0);
            $table->integer('monthly_image_limit')->default(0);
            $table->integer('monthly_audio_limit')->default(0);
            $table->integer('monthly_video_limit')->default(0);
            $table->integer('monthly_file_limit')->default(0);
            $table->decimal('price', 8, 2)->default(0);
            $table->string('currency')->default('USD');
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly');
            $table->boolean('is_active')->default(true);

            //template for additional features
            $table->json('features')->nullable();

            //template for addons
            $table->json('addons')->nullable();

            //template for custom fields
            $table->json('custom_fields')->nullable();

            // //template for custom fields
            // $table->json('custom_fields')->nullable();

            $table->string('templates')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
