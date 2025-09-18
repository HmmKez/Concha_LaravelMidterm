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
        Schema::create('employee_project', function (Blueprint $table) {
    // Pivot table for many-to-many
    $table->foreignId('proj_id')->constrained()->onDelete('cascade');
    $table->foreignId('emp_id')->constrained()->onDelete('cascade');
    $table->primary(['proj_id', 'emp_id']); // Composite key
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_project');
    }
};
