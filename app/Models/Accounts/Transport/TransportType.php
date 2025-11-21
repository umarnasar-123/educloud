<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportType extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_transport_type';

    protected $fillable = [
        'assign_company',
        'assign_head_of_transport',
        'transport_type_code',
        'transport_type_title',
        'status',
        'created_by',
        'updated_by'
    ];
}
