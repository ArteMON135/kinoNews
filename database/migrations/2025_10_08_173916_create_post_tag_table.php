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
        Schema::create('post_tag', function (Blueprint $table) {
            // ID из таблицы posts
            $table->foreignId('article_id')->constrained()->onDelete('cascade');

            // ID из таблицы tags
            $table->foreignId('article_tag_id')->constrained()->onDelete('cascade');

            // Указываем, что пара (post_id, tag_id) должна быть уникальной,
            // чтобы не привязать один и тот же тег к посту дважды.
            $table->primary(['article_id', 'article_tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_tag');
    }
};
