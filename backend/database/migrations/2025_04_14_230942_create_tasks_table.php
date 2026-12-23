<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('creator')->constrained('users', 'id')->onDelete('cascade');
            $table->string('title')->required();
            $table->text('description')->nullable();
            // $table->foreignUuid('group')->constrained('groups', 'id')->onDelete('cascade')->nullable();
            $table->boolean('repeat')->default(false);
            $table->string('period')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
