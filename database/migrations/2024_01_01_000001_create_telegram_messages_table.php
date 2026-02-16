<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telegram_messages', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('telegram_message_id')->unique();
            $table->string('channel_id');
            $table->text('content')->nullable();
            $table->string('media_type')->nullable(); // photo, video, document, etc.
            $table->json('media_files')->nullable(); // Store multiple media file IDs
            $table->integer('views')->default(0);
            $table->timestamp('telegram_date');
            $table->enum('status', ['pending', 'approved', 'rejected', 'published'])->default('pending');
            $table->boolean('auto_publish')->default(false);
            $table->boolean('post_to_instagram')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->string('facebook_post_id')->nullable();
            $table->string('instagram_post_id')->nullable();
            $table->timestamps();
            
            $table->index('status');
            $table->index('telegram_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telegram_messages');
    }
};
