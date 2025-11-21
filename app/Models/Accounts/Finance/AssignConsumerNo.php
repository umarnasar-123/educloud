<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignConsumerNo extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'um_consumer_no';

    protected $fillable = [
        'assign_company',
        'assign_head_utility',
        'assign_utility_group',
        'assign_utility_type',
        'consumer_no_code',
        'consumer_no_title',
        'status',
        'created_by',
        'updated_by'
    ];
}
