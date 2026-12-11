<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            if (!Schema::hasColumn('patients', 'program')) {
                $table->string('program')->nullable()->after('course');
            }
            if (!Schema::hasColumn('patients', 'work_status')) {
                $table->string('work_status')->nullable()->after('position');
            }
            if (!Schema::hasColumn('patients', 'year')) {
                $table->string('year')->nullable()->after('program');
            }
            if (!Schema::hasColumn('patients', 'sex')) {
                $table->string('sex')->nullable()->after('gender');
            }
        });
    }

    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('patients', 'program'))     $columnsToDrop[] = 'program';
            if (Schema::hasColumn('patients', 'work_status')) $columnsToDrop[] = 'work_status';
            if (Schema::hasColumn('patients', 'year'))        $columnsToDrop[] = 'year';
            if (Schema::hasColumn('patients', 'sex'))         $columnsToDrop[] = 'sex';

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};