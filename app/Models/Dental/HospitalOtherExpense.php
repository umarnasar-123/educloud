<?php

namespace App\Models\Dental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalOtherExpense extends Model
{
    use HasFactory;
    protected $fillable = ['id','expense_amount','expense_name','expense_description','transaction_status','transaction_date','tranaction_id',
        'created_at','updated_at','entry_user'];
}
