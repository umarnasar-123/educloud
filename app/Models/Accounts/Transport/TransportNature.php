<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportNature extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_transport_nature';

    protected $fillable = [
        'assign_company',
        'assign_head_of_transport',
        'transport_nature_code',
        'transport_nature_title',
        'status',
        'created_by',
        'updated_by'
    ];
}
