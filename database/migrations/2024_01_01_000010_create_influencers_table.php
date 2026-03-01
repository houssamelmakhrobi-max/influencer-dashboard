<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('influencers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('handle')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('platform')->default('instagram'); // instagram, tiktok, youtube, etc.
            $table->string('niche')->nullable();
            $table->string('avatar')->nullable();
            $table->enum('status', ['active', 'inactive', 'paused'])->default('active');
            $table->text('notes')->nullable();
            $table->string('drive_folder_id')->nullable();
            $table->string('drive_folder_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('influencers');
    }
};
