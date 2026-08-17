<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // حقل لتحديد ما إذا كان المستخدم HR (صلاحيات كاملة)
            $table->boolean('is_hr')->default(false)->after('email');

            // ربط المستخدم بقسم معين (يكون null في حال كان HR)
            $table->foreignId('department_id')
                  ->nullable()
                  ->after('is_hr')
                  ->constrained('departments')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn(['is_hr', 'department_id']);
        });
    }
};
