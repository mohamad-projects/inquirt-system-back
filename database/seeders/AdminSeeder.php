<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // استيراد موديل المستخدم
use Illuminate\Support\Facades\Hash; // استيراد نظام التشفير

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
 // database/seeders/AdminSeeder.php
public function run()
{
    $depts = ['Human Resources', 'IT', 'Marketing', 'Sales', 'Finance'];
    foreach ($depts as $name) {
        \App\Models\Department::create(['name' => $name]);
    }

    $hrDept = \App\Models\Department::where('name', 'Human Resources')->first();

    \App\Models\User::create([
        'name' => 'HR Manager',
        'email' => 'admin@sana.com',
        'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
        'department_id' => $hrDept->id,
        'is_hr' => true,
    ]);
}
}
