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
        Schema::create('schedule_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('shift_id')->nullable()->constrained('shifts')->nullOnDelete();
            $table->date('work_date');
            $table->unsignedTinyInteger('day_of_week'); // 0 = Sun, 1 = Mon ... 6 = Sat
            $table->enum('status', ['WORKING', 'OFF', 'SPECIAL_WORK', 'LEAVE', 'HOLIDAY'])->default('WORKING');
            $table->time('time_in')->nullable();
            $table->time('time_out')->nullable();
            $table->boolean('is_overnight')->default(false);
            $table->unsignedInteger('break_minutes')->default(0);
            $table->unsignedInteger('working_minutes')->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_manually_edited')->default(false);
            $table->timestamps();

            $table->unique(['schedule_id', 'work_date']);
            $table->index(['user_id', 'work_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_days');
    }
};
