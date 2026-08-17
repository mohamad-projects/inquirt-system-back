<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
protected $fillable = ['name', 'job_title', 'image', 'start_time', 'end_time', 'manager_id', 'department_id'];

public function department() {
    return $this->belongsTo(Department::class);
}}
