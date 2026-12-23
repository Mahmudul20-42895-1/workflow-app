<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_profiles', 'phone')) {
                $table->string('phone')->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('employee_profiles', 'work_location')) {
                $table->string('work_location')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('employee_profiles', 'email')) {
                $table->string('email')->nullable()->after('work_location');
            }
            if (!Schema::hasColumn('employee_profiles', 'salary_type')) {
                $table->string('salary_type')->nullable()->default('monthly')->after('email');
            }
            if (!Schema::hasColumn('employee_profiles', 'basic_salary')) {
                $table->decimal('basic_salary', 12, 2)->default(0)->after('salary_type');
            }
            if (!Schema::hasColumn('employee_profiles', 'allowance')) {
                $table->decimal('allowance', 12, 2)->default(0)->after('basic_salary');
            }
            if (!Schema::hasColumn('employee_profiles', 'overtime_rate')) {
                $table->decimal('overtime_rate', 12, 2)->default(0)->after('allowance');
            }
            if (!Schema::hasColumn('employee_profiles', 'deduction')) {
                $table->decimal('deduction', 12, 2)->default(0)->after('overtime_rate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employee_profiles', function (Blueprint $table) {
            $table->dropColumn([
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
