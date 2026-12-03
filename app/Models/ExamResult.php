<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
     protected $fillable = [
        'exam_id', 'user_id', 'total_questions', 'attempted', 'correct', 'wrong', 'marks_obtained','answers','status',
    ];

  public function exam()
{
    return $this->belongsTo(Exam::class, 'exam_id');
}


        public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

}
