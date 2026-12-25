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
        Schema::create('bug_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('severity'); // S1, S2, S3, S4
            $table->string('where_found'); // staging, user_testing, production
            $table->text('steps');
            $table->text('expected_result');
            $table->text('actual_result');
            $table->foreignId('related_item_id')->nullable()->constrained('backlog_items')->nullOnDelete();
            $table->string('status')->default('open'); // open, in_progress, resolved, closed
            $table->foreignId('sprint_id')->nullable()->constrained('sprints')->nullOnDelete(); // S1 -> active sprint
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['project_id', 'status']);
            $table->index(['severity', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bug_reports');
    }
};
