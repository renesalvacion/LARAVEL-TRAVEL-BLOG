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
     Schema::create('blogs', function (Blueprint $table) {
    $table->id();
    $table->string('image');
    $table->string('country');
    $table->string('title');
    $table->text('content');

    // Add this line to store the ID of the user who created the blog
    $table->unsignedBigInteger('user_id');

    // Optional: Add foreign key constraint for integrity
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
