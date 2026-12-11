<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'student_id';
    protected $fillable = [
        'student_name', 'email', 'gender', 'enrollment_date', 'description', 'department_id'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'dept_id');
    }
}