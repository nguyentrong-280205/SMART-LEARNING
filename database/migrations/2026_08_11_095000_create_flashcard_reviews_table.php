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
        Schema::create('flashcard_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('no action');
            $table->foreignId('flashcard_id')->constrained()->cascadeOnDelete();
            
            $table->string('status')->default('learning'); // learning, reviewing, mastered
            $table->float('interval')->default(0); // Khoảng cách ngày, 0 = chưa ôn, 1 = 1 ngày...
            $table->float('ease_factor')->default(2.5); // Hệ số dễ
            $table->timestamp('next_review_at')->nullable(); // Thời điểm ôn tập tiếp theo
            
            $table->timestamps();

            // Mỗi user chỉ có 1 review state trên mỗi flashcard
            $table->unique(['user_id', 'flashcard_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flashcard_reviews');
    }
};
