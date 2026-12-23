<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('schedules', 'employee_name')) {
                $table->string('employee_name')->nullable()->after('title');
            }
            if (!Schema::hasColumn('schedules', 'job_title')) {
                $table->string('job_title')->nullable()->after('employee_name');
            }
            if (!Schema::hasColumn('schedules', 'department')) {
                $table->string('department')->nullable()->after('job_title');
            }
            if (!Schema::hasColumn('schedules', 'phone')) {
                $table->string('phone')->nullable()->after('department');
            }
            if (!Schema::hasColumn('schedules', 'work_location')) {
                $table->string('work_location')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('schedules', 'email')) {
                $table->string('email')->nullable()->after('work_location');
            }
            if (!Schema::hasColumn('schedules', 'salary_type')) {
                $table->string('salary_type')->nullable()->default('monthly')->after('email');
            }
            if (!Schema::hasColumn('schedules', 'basic_salary')) {
                $table->decimal('basic_salary', 12, 2)->nullable()->after('salary_type');
            }
            if (!Schema::hasColumn('schedules', 'allowance')) {
                $table->decimal('allowance', 12, 2)->nullable()->after('basic_salary');
            }
            if (!Schema::hasColumn('schedules', 'overtime_rate')) {
                $table->decimal('overtime_rate', 12, 2)->nullable()->after('allowance');
            }
            if (!Schema::hasColumn('schedules', 'deduction')) {
                $table->decimal('deduction', 12, 2)->nullable()->after('overtime_rate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn([
                'employee_name',
                'job_title',
                'department',
                'phone',
                'work_location',
                'email',
                'salary_type',
                'basic_salary',
                'allowance',
                'overtime_rate',
                'deduction',
            ]);
        });
    }
};
