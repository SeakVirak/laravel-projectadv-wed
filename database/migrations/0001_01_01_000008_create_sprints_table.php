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
        Schema::create('sprints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('goal')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('state')->default('planned');
            $table->unsignedSmallInteger('capacity')->nullable(); // story points capacity, typed by PM
            $table->text('capacity_note')->nullable(); // required if points exceed capacity
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'state']);
            $table->index(['project_id', 'start_date', 'end_date']);
        });

        Schema::create('sprint_backlog_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sprint_id')->constrained()->cascadeOnDelete();
            $table->foreignId('backlog_item_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['sprint_id', 'backlog_item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sprint_backlog_item');
        Schema::dropIfExists('sprints');
    }
};
