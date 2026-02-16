<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publish_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('telegram_message_id')->constrained()->onDelete('cascade');
            $table->string('facebook_post_id')->nullable();
            $table->enum('status', ['success', 'failed', 'pending'])->default('pending');
            $table->text('error_message')->nullable();
            $table->json('response_data')->nullable();
            $table->timestamp('attempted_at');
            $table->timestamps();
            
            $table->index('status');
            $table->index('attempted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publish_logs');
    }
};
