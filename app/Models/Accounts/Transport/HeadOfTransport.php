<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadOfTransport extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_head_of_transport';

    protected $fillable = [
        'assign_company',
        'head_of_transport_code',
        'head_of_transport_title',
        'status',
        'created_by',
        'updated_by'
    ];
}
