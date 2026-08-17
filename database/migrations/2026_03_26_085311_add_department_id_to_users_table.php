<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
 public function up()
{
    Schema::table('users', function (Blueprint $table) {
        // نجعله nullable لأن الـ HR لا يتبع لقسم محدد (لديه صلاحية على الكل)
        $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null');
        $table->string('role')->default('manager'); // 'admin' للـ HR و 'manager' لمدير القسم
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
