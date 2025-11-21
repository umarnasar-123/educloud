<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintType extends Model
{
    use HasFactory;
    protected $primaryKey = "complaint_type_id";
    public $timestamps = false;
    protected $fillable = ['complaint_type_id','complaint_type','complaint_for','complaint_category','status'];
}
