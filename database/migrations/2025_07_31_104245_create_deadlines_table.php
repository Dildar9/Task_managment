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
        Schema::create('deadlines', function (Blueprint $table) {
          $table->id();
        $table->foreignId('task_id')->constrained()->onDelete('cascade');  // Foreign key to tasks table
        $table->date('old_deadline');
        $table->date('new_deadline');
        $table->string('reason');
        $table->enum('status', ['pending', 'approved', 'disapproved'])->default('pending');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deadlines');
    }
};
