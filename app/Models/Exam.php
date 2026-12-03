<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $table = 'exam';
    
     protected $fillable = [
        'subject_id',
        'class_id',
        'no_of_questions',
        'marks_per_question',
        'total_marks',
        'status',
        'exam_time',
    ];

public function exam()
{
    return $this->belongsTo(Exam::class, 'exam_id');
}

    public function class()
    {
        return $this->belongsTo(\App\Models\ClassModel::class);
    }
    public function subject()
    {
        return $this->belongsTo(\App\Models\Subject ::class);
    }

    public function questions()
{
    return $this->hasMany(ExamQuestion::class);
}


}
