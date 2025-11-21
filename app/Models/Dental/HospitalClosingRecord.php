<?php

namespace App\Models\Dental;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalClosingRecord extends Model
{
    use HasFactory;
    protected $fillable = ['id','c_one','c_two','c_five','n_twenty','n_ten','n_fifty','n_seventy_five','n_hundred',
'n_five_hundred','n_thousand','n_five_thousand','closing_date','closing_sum','entry_user','created_at','updated_at'];
}
