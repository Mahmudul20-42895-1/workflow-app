<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_day_id')->nullable()->constrained('schedule_days')->nullOnDelete();
            $table->date('work_date');
            $table->time('shift_start')->nullable();
            $table->time('shift_end')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->enum('status', ['on_time', 'late', 'missed'])->default('on_time');
            $table->timestamps();

            $table->unique(['user_id', 'work_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_attendances');
    }
};
