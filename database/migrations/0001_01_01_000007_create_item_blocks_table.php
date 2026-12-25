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
        Schema::create('item_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('backlog_item_id')->constrained()->cascadeOnDelete();
            $table->text('reason');
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('blocked_at')->useCurrent();
            $table->timestamp('unblocked_at')->nullable();
            $table->timestamps();
        });

        Schema::table('item_blocks', function (Blueprint $table) {
            $table->index(['backlog_item_id', 'unblocked_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_blocks');
    }
};
