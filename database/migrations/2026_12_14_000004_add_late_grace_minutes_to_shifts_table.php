<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            if (!Schema::hasColumn('shifts', 'late_grace_minutes')) {
                $table->unsignedSmallInteger('late_grace_minutes')->default(0)->after('default_break_minutes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            if (Schema::hasColumn('shifts', 'late_grace_minutes')) {
                $table->dropColumn('late_grace_minutes');
            }
        });
    }
};
