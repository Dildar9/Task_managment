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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
        $table->string('title');
        $table->text('description');
        $table->string('revision_file')->nullable(); 
       $table->enum('status', [
            'new',
            'developing',
            'sqa_testing',
            'revision_needed',
            'complete',
            'finalized',
        ])->default('new'); 
        $table->date('deadline');
       $table->foreignId('assigned_to')->nullable(); // No foreign key constraint here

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
