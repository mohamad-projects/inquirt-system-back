<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
  // أضف الحقول الجديدة إلى الـ fillable
protected $fillable = [
    'name',
    'email',
    'password',
    'is_hr',          // أضفه هنا
    'department_id',  // أضفه هنا
];

// علاقة المستخدم مع القسم
public function department()
{
    return $this->belongsTo(Department::class);
}


// علاقة المستخدم مع الموظفين (إذا كان مدير قسم)
public function employees()
{
    return $this->hasMany(Employee::class, 'department_id', 'department_id');
}
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
