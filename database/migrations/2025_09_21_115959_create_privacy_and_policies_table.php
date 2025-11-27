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
        Schema::create('privacy_and_policies', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
            $table->string('title');            // Title of the policy
            $table->string('slug')->unique();   // Slug for URL
            $table->text('description')->nullable(); // Policy description, can be null
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('privacy_and_policies');
    }
};