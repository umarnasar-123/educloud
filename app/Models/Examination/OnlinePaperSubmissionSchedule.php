<?php

namespace App\Models\Examination;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnlinePaperSubmissionSchedule extends Model
{
    use HasFactory;
    protected $primaryKey = "online_paper_submission_schedule";
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['project_id', 'faculty_id', 'offer_type', 'activity', 'submission_start_from_date', 'submission_due_date'];
}
