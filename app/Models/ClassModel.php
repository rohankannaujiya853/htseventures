<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'class';
    protected $fillable = ['class', 'status'];

    public function exams()
    {
        return $this->hasMany(\App\Models\Exam::class, 'class_id');
    }

}
