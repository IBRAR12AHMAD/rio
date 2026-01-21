<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingCreate extends Model
{

    public $table = 'meeting_create';

        public $fillable =[
        'meeting_title',
        'student_application_id',
        'exam_created_id',
        'interviewer_email',
        'student_email',
        'start_time',
        'end_time',
        'interview_date',
        'interview_time',
        'interviewers',
        'interview_outcome',
        'interview_remarks',
    ];
}
