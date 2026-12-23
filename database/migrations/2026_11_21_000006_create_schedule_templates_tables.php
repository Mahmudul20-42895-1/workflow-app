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
        Schema::create('schedule_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('template_name');
            $table->text('description')->nullable();
            $table->unsignedInteger('total_days')->default(30);
            $table->timestamps();

            $table->index(['user_id', 'template_name']);
        });

        Schema::create('schedule_template_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('schedule_templates')->onDelete('cascade');
            $table->unsignedInteger('day_offset'); // Offset 0 to (total_days - 1)
            $table->unsignedTinyInteger('day_of_week');
            $table->foreignId('shift_id')->nullable()->constrained('shifts')->nullOnDelete();
            $table->enum('status', ['WORKING', 'OFF', 'SPECIAL_WORK', 'LEAVE', 'HOLIDAY'])->default('WORKING');
            $table->time('time_in')->nullable();
            $table->time('time_out')->nullable();
            $table->boolean('is_overnight')->default(false);
            $table->unsignedInteger('break_minutes')->default(0);
            $table->timestamps();

            $table->index(['template_id', 'day_offset']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_template_items');
        Schema::dropIfExists('schedule_templates');
    }
};
