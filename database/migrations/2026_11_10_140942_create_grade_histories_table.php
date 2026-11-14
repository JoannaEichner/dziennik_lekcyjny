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
        Schema::create('grade_histories', function (Blueprint $table) {
        $table->id();

        $table->foreignId('grade_id')
            ->constrained('grades');

        $table->foreignId('changed_by')
            ->constrained('users');

        $table->decimal('old_grade', 2, 1);
        $table->decimal('new_grade', 2, 1);

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_histories');
    }
};
