<?php

namespace App\Models\Academia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionGuideline extends Model
{
    use HasFactory;
    protected $fillable =['guidelines_sno','guidelines_name','guidelines_url','icon_name'];
}
