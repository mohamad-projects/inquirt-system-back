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
  // database/migrations/xxxx_setup_departments_and_roles.php
public function up()
{
    // 1. جدول الأقسام
    Schema::create('departments', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique();
        $table->timestamps();
    });

    // 2. إضافة القسم للمدراء (Users)
    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('department_id')->nullable()->constrained('departments');
        $table->boolean('is_hr')->default(false); // لتمييز مدير الموارد البشرية
    });

    // 3. إضافة القسم للموظفين
    Schema::table('employees', function (Blueprint $table) {
        $table->foreignId('department_id')->nullable()->constrained('departments');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
