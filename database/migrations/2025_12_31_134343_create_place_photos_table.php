<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('place_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('place_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // null = admin upload, not null = user upload
            $table->foreignId('review_id')->nullable()->constrained()->onDelete('cascade'); // jika dari review
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->boolean('is_approved')->default(true); // admin photo auto approved, user photo need approval
            $table->boolean('is_primary')->default(false); // main photo
            $table->integer('order')->default(0); // untuk sorting
            $table->timestamps();

            // Index untuk performa
            $table->index('place_id');
            $table->index('is_approved');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('place_photos');
    }
};
