<?php

namespace App\Models\Accounts\Transport;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportAgreement extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table = 'tr_transport_agreement';

    protected $fillable = [
        'assign_company',
        'assign_head_of_transport',
        'assign_transport_type',
        'assign_transport_nature',
        'start_date_agreement',
        'expiry_date_agreement',
        'assign_sub_gl_expense',
        'assign_vendor_account',
        'upload_agreement',
        'status',
        'created_by',
        'updated_by'
    ];
}
